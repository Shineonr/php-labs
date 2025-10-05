<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registration;
use App\Models\User;
use App\Models\Workshop;
use App\Models\WorkshopType;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreWorkshopRequest;
use App\Http\Requests\UpdateWorkshopRequest;

class IndexController extends Controller
{
    public function showMainPage()
    {
        $masterclassTypes = WorkshopType::all();
        $user = auth()->user();
        $registeredMasterclasses = null;

        if ($user) {
            $registrations = Registration::with('workshop.type', 'workshop.master')->where('user_id', $user->id)->get();
            $registeredMasterclasses = $registrations->pluck('workshop');
        }

        return view('home', compact('masterclassTypes', 'registeredMasterclasses'));
    }



    public function showCabinet(Request $request)
    {
        $user = auth()->user();
        $masterclassTypes = WorkshopType::all();
        $query = Workshop::with('registrations.user')->where('user_id', $user->id);
        $title = 'Все мастер-классы'; 

        if ($request->has('category')) {
            $categoryId = $request->category;
            $query->where('workshop_type_id', $categoryId);

            $category = $masterclassTypes->firstWhere('id', $categoryId);
            if ($category) {
                $title = $category->name;
            } else {
                $title = 'Мастер-классы';
            }
        }

        $masterclasses = $query->get();

        return view('cabinet', compact('user', 'masterclasses', 'masterclassTypes', 'title'));
    }

    public function showOneWorkshop($id)
    {
        $masterclass = Workshop::with('type')->findOrFail($id);
        $masterclassTypes = WorkshopType::all();

        return view('show_one_workshop', compact('masterclass', 'masterclassTypes'));
    }

    public function showByCategory($category){
        $masterclassInfo = Workshop::where('workshop_type_id', $category)->get();
        $masterclassTypes = WorkshopType::all();
        $masterclassType = WorkshopType::where('id', $category)->first();

        return view('category', compact('masterclassInfo', 'masterclassTypes','masterclassType'));
    }
    public function addWorkshop()
    {
        $masterclassTypes = WorkshopType::all();
        return view('create_workshop', compact('masterclassTypes'));
    }

    public function getTimeSlots(Request $request)
    {
        $date = $request->query('date');
        if (!$date) {
            return response()->json(['occupied' => []]);
        }

        $timeslots = Workshop::where('date', $date)->pluck('time_slot')->toArray();

        return response()->json(['occupied' => $timeslots]);
    }

    public function storeWorkshop(StoreWorkshopRequest $request)
    {
        $validated = $request->validated();
        $validated['user_id'] = auth()->id();
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('img'), $imageName);
            $validated['image'] = $imageName;
        }

        Workshop::create($validated);

        return redirect()->route('masterclass.cabinet')->with('success', 'Мастер-класс успешно добавлен');
    }

    public function editWorkshop($id)
    {
        $workshop = Workshop::with('registrations')->findOrFail($id);

        if ($workshop->registrations->isNotEmpty()) {
            return redirect()->route('masterclass.cabinet')
                ->with('error', 'Нельзя редактировать мастер-класс, на который уже есть записи.');
        }

        $masterclass = Workshop::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
        return view('edit', compact('masterclass'));
    }

    public function updateWorkshop(UpdateWorkshopRequest $request, $id)
    {
        $masterclass = Workshop::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
        $masterclass->update([
            'description' => $request->description,
            'price' => $request->price,
        ]);

        return redirect()->route('masterclass.cabinet')->with('success', 'Мастер-класс обновлён');
    }

    public function showConfirmPage($id)
    {
        $masterclass = Workshop::with(['type', 'master'])->findOrFail($id);
        $user = auth()->user();

        $alreadyRegistered = Registration::where('user_id', $user->id)->where('workshop_id', $masterclass->id)->exists();

        if ($alreadyRegistered) {
            return redirect()->route('masterclass.category', ['category' => $masterclass->workshop_type_id])
                ->with('error', 'Вы уже записаны на этот мастер-класс.');
        }

        $currentRegistrationsCount = Registration::where('workshop_id', $masterclass->id)->count();

        if ($currentRegistrationsCount >= $masterclass->max_participants) {
            return redirect()->route('masterclass.category', ['category' => $masterclass->workshop_type_id])
                ->with('error', 'Свободных мест нет.');
        }

        return view('confirm', compact('masterclass', 'user'));
    }

    public function storeRegistration($id)
    {
        $masterclass = Workshop::findOrFail($id);
        $user = auth()->user();

        $alreadyRegistered = Registration::where('user_id', $user->id)->where('workshop_id', $masterclass->id)->exists();

        $currentRegistrationsCount = Registration::where('workshop_id', $masterclass->id)->count();

        if ($alreadyRegistered || $currentRegistrationsCount >= $masterclass->max_participants) {
            return redirect()->route('masterclass.category', ['category' => $masterclass->workshop_type_id])
                ->with('error', 'Нельзя записаться повторно или нет мест.');
        }

        Registration::create([
            'user_id' => $user->id,
            'workshop_id' => $masterclass->id,
        ]);

        return redirect()->route('masterclass.category', ['category' => $masterclass->workshop_type_id])
            ->with('success', 'Вы успешно записались на мастер-класс!');
    }



}
