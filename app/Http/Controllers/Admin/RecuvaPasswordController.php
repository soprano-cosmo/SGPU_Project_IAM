<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RecuvaPasswordController extends Controller
{
    public const TEMP_PASSWORD = 'password';

    public function index(Request $request)
    {
        $roleFilter = $request->query('role', 'tous');
        $search = trim((string) $request->query('search', ''));

        $roles = Role::orderBy('name')->get()->keyBy('name');

        $query = User::with('role')->orderBy('name');

        if ($roleFilter !== 'tous' && isset($roles[$roleFilter])) {
            $query->where('role_id', $roles[$roleFilter]->id);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Ne pas afficher le super-admin aux non super-admins (sécurité)
        if (!$request->user()->isSuperAdmin()) {
            $query->where('email', '!=', \Database\Seeders\SuperAdminSeeder::SUPER_ADMIN_EMAIL);
        }

        $users = $query->paginate(20)->withQueryString();

        $counts = [
            'tous' => User::count(),
            'admin' => User::whereHas('role', fn ($q) => $q->where('name', 'admin'))->count(),
            'professeur' => User::whereHas('role', fn ($q) => $q->where('name', 'professeur'))->count(),
            'etudiant' => User::whereHas('role', fn ($q) => $q->where('name', 'etudiant'))->count(),
        ];

        return view('admin.recuva-password', compact(
            'users',
            'roleFilter',
            'search',
            'counts'
        ));
    }

    public function forceReset(Request $request, User $user)
    {
        $admin = $request->user();

        if ($user->id === $admin->id) {
            return redirect()
                ->route('admin.recuva-password.index')
                ->with('error', 'Vous ne pouvez pas forcer la réinitialisation de votre propre compte.');
        }

        if ($user->isSuperAdmin() && !$admin->isSuperAdmin()) {
            abort(403, 'Action non autorisée sur le compte super administrateur.');
        }

        if (!$user->is_active) {
            return redirect()
                ->route('admin.recuva-password.index')
                ->with('error', "Le compte de {$user->name} est désactivé. Réactivez-le d'abord.");
        }

        DB::transaction(function () use ($user) {
            $user->password = self::TEMP_PASSWORD; // cast "hashed" gère le bcrypt
            $user->needs_password_customization = true;
            $user->first_login = false;
            $user->save();
        });

        return redirect()
            ->route('admin.recuva-password.index', $request->only(['role', 'search']))
            ->with('success', "Réinitialisation forcée pour {$user->name}.")
            ->with('temp_password', self::TEMP_PASSWORD)
            ->with('temp_user', [
                'name' => $user->name,
                'email' => $user->email,
            ]);
    }
}
