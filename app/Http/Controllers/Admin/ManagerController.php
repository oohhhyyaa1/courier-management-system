<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreManagerRequest;
use App\Http\Requests\UpdateManagerRequest;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ManagerController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', User::class);
        $managers = User::with('branch')->where('role', 'manager')->orderBy('name')->paginate(15);
        return view('admin.managers.index', compact('managers'));
    }

    public function create(): View
    {
        $this->authorize('create', User::class);
        $branches = Branch::orderBy('name')->get();
        return view('admin.managers.form', ['manager' => new User(), 'branches' => $branches]);
    }

    public function store(StoreManagerRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $manager = new User();
        $manager->name = $data['name'];
        $manager->email = $data['email'];
        $manager->password = Hash::make($data['password']);
        $manager->role = 'manager';
        $manager->branch_id = $data['branch_id'];
        $manager->save();

        return redirect()->route('admin.managers.index')->with('success', 'Manager account created.');
    }

    public function edit(User $manager): View
    {
        $this->authorize('update', $manager);
        $branches = Branch::orderBy('name')->get();
        return view('admin.managers.form', compact('manager', 'branches'));
    }

    public function update(UpdateManagerRequest $request, User $manager): RedirectResponse
    {
        $data = $request->validated();
        $manager->name = $data['name'];
        $manager->email = $data['email'];
        $manager->branch_id = $data['branch_id'];
        if (!empty($data['password'])) {
            $manager->password = Hash::make($data['password']);
        }
        $manager->save();

        return redirect()->route('admin.managers.index')->with('success', 'Manager account updated.');
    }

    public function destroy(User $manager): RedirectResponse
    {
        $this->authorize('delete', $manager);
        $manager->delete();
        return redirect()->route('admin.managers.index')->with('success', 'Manager account deleted.');
    }
}
