<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\rdv_demande;
use App\Models\Utilisateur;
use App\Models\P_rdv;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash; // Ajout de Hash pour le mot de passe

class rdv extends Controller
{
    
    public function admin()
    {
        $adminRole = Role::where('libelle', 'admin')->first();

        
        $users = Utilisateur::whereHas('role', function ($query) use ($adminRole) {
            $query->where('id_role', $adminRole->id);
        })->get();

        return view('admin/admin', compact('users'));
    }
    
    /**
     * Affiche la liste des utilisateurs avec le rôle 'croyant'.
     */
    public function croyants()
    {
        $croyantRole = Role::where('libelle', 'croyant')->first();

        
        $croyants = utilisateur::whereHas('Role', function ($query) use ($croyantRole) {
            $query->where('id_role', $croyantRole->id);
        })->get();

        return view('admin/croyants', compact('croyants'));
    }
    
    public function dashboard(){
        $totagent=utilisateur::count();
        return view('admin/dashboard',compact('totagent'));
    }
    
    /**
     * Affiche la liste des utilisateurs avec le rôle 'pasteur'.
     */
    public function pasteurs(){
        // Récupère tous les utilisateurs ayant le rôle 'pasteur'
    $pasteurs = Utilisateur::whereHas('Role', function ($query) {
        $query->where('libelle', 'pasteur');
    })->orderBy('id', 'desc')->get();
    

        return view('admin/pasteurs', compact('pasteurs'));
    }
    
    /**
     * Affiche la liste des rôles et le formulaire d'insertion.
     */
    public function roles(){
        // Récupérer tous les rôles
        $roles = role::all();

        // Retourner la vue avec les rôles
        return view('roles', compact('roles'));
    }
    
    // =========================================================================
    // LOGIQUE D'INSERTION ET DE GESTION DES RÔLES
    // =========================================================================
    
    /**
     * Traite l'insertion d'un nouveau rôle.
     */
    public function storeRole(Request $request){
        // Validation des données
        $validator = Validator::make($request->all(), [
            'libelle' => 'required|string|max:255|unique:role,libelle',
        ]);

        if ($validator->fails()) {
            return redirect()->route('roles')->withErrors($validator)->withInput();
        }

        // Création du rôle
        Role::create([
            'libelle' => $request->libelle,
        ]);

        return redirect()->route('roles')->with('success', 'Le rôle a été ajouté avec succès.');
    }
     // =========================================================================
    // LOGIQUE D'INSERTION DES UTILISATEURS (Admin, Pasteur, Croyant)
    // =========================================================================
    
    /**
     * Fonction générique pour insérer un utilisateur et lui assigner un rôle.
     * @param Request $request
     * @param string $roleName
     * @param string $redirectRouteName
     * @return \Illuminate\Http\RedirectResponse
     */
private function storeUserWithRole(Request $request, string $roleName, string $redirectRouteName)
{
   
    // 2. Recherche du rôle
    $role = Role::where('libelle', $roleName)->first();

    if (!$role) {
        return back()->with('error', "Erreur : le rôle '{$roleName}' n'existe pas.")->withInput();
    }

    // 3. Création de l'utilisateur
    $user = new Utilisateur();
    $user->prenom = $request->prenom;
    $user->nom = $request->nom;
    $user->telephone = $request->telephone;
    $user->password = Hash::make($request->password);
    $user->save();

    // 4. Assignation du rôle
    $user->role()->attach($role->id);

    return redirect()->route($redirectRouteName)
        ->with('success', "L'utilisateur ({$roleName}) a été ajouté avec succès.");
}


    /**
     * Traite l'insertion d'un nouvel Administrateur.
     */
    public function storeAdmin(Request $request)
    {
        return $this->storeUserWithRole($request, 'admin', 'admin');
    }

    public function storePasteur(Request $request)
    {
        return $this->storeUserWithRole($request, 'pasteur', 'pasteurs');
    }

    public function storeCroyant(Request $request)
    {
        return $this->storeUserWithRole($request, 'croyant', 'croyants');
    }

    
    // =========================================================================
    // LOGIQUE DE GESTION DES UTILISATEURS (Mise à jour)
    // =========================================================================
    
    /**
     * Change le rôle d'un utilisateur.
     */
    public function changeRole(Request $request, $userId)
    {
        $request->validate([
            'new_role_id' => 'required|exists:Role,id',
        ]);

        $user = utilisateur::findOrFail($userId);
        $newRoleId = $request->input('new_role_id');

        // Supprimer tous les rôles existants de l'utilisateur
        $user->role()->detach();

        // Attacher le nouveau rôle
        $user->role()->attach($newRoleId);

        return back()->with('success', 'Le rôle de l\'utilisateur a été mis à jour.');
    }
    
    /**
     * Change l'état d'un utilisateur (nécessite une colonne 'is_active' dans la table 'users').
     */
    public function toggleStatus($userId)
    {
        $user = Utilisateur::findOrFail($userId);
        
        // Logique de changement d'état (activation/désactivation)
        // NOTE: Cette logique suppose que vous avez ajouté une colonne 'is_active' (boolean) à votre table 'users'.
        // Si cette colonne n'existe pas, vous devez d'abord créer une migration pour l'ajouter.
        
        // Basculer l'état
        $user->is_active = !$user->is_active;
        $user->save();
        
        return back()->with('success', 'L\'état de l\'utilisateur a été basculé avec succès.');
    }
    
    // =========================================================================
    // LOGIQUE D'INSERTION DE RDV
    // =========================================================================
    
    /**
     * Traite l'insertion d'un nouveau RDV (p_rdv).
     */
    public function storeRdv(Request $request){
    
    P_rdv::create([
        'jours' => $request->jours,
        'h_debut' => $request->h_debut,
        'h_fin' => $request->h_fin,
        'id_user' => auth()->id(),
    ]);

    return back()->with('success', 'Rendez-vous créé avec succès.');
    }



    
    // =========================================================================
    // AUTRES VUES EXISTANTES
    // =========================================================================
    
    public function croyant_dashboard(){
        return view('croyants/croyant_dashboard');
    }
    public function his_rdv(){
        return view('croyants/his_rdv');
    }
    
    public function mesDemandes(){
        $croyant_id = Auth::id();

        $demandes = rdv_demande::where('id_croyant', $croyant_id)
            ->with(['p_rdv.user', 'p_rdv']) 
            // p_rdv.user → pasteur
            ->orderBy('created_at', 'desc')
            ->get();

        return view('croyants/me_rdv', compact('demandes'));
    }
    public function annuler($id){
        $demande = rdv_demande::findOrFail($id);

        // Vérifier que c’est bien la demande du croyant connecté
        if ($demande->id_croyant != Auth::id()) {
            return back()->with('error', "Vous n'avez pas la permission d'annuler cette demande.");
        }

        // Suppression / ou changement de statut
        $demande->delete();

        return back()->with('success', 'Votre demande a été annulée.');
    }


    public function p_rdv(){
        // On récupère les pasteurs
        $pasteurs = Utilisateur::whereHas('role', function($q){
            $q->where('libelle', 'pasteur');
        })
        ->with('pRdv') // liste des rdv liés
        ->get();

        return view('croyants/p_rdv', compact('pasteurs'));

    }




    public function creer_rdv(){
        return view('pasteur/creer_rdv');
    }
    public function demande_rdv(){
        return view('pasteur/demande_rdv');
    }

    public function demandes(){
        $pasteur_id = Auth::id();

        // Récupérer toutes les demandes liées aux rdv du pasteur connecté
        $demandes = rdv_demande::whereHas('rdv', function($q) use ($pasteur_id) {
            $q->where('id_user', $pasteur_id);
        })
        ->with(['croyant', 'rdv'])
        ->orderBy('created_at', 'desc')
        ->get();

        return view('pasteur/demande_rdv', compact('demandes'));
    }

    public function demander(Request $request){
        $request->validate([
            'rdv_id' => 'required|exists:p_rdv,id'
        ]);

        rdv_demande::create([
            'rdv_id' => $request->rdv_id,
            'id_croyant' => Auth::id(),
        ]);

        return back()->with('success', 'Votre demande de rendez-vous a été envoyée.');
    }
    public function accepter($id){
        $demande = rdv_demande::findOrFail($id);
        $demande->statut = 'accepte';
        $demande->save();

        return back()->with('success', 'Rendez-vous accepté.');
    }
    
    public function reprogrammer($id) {
        $demande = rdv_demande::findOrFail($id);
        $demande->statut = 'reprogramme';
        $demande->save();

        return back()->with('success', 'La demande a été mise en attente de reprogrammation.');
    }

    //public function gestion_rdv(){
      //  $rdvs = P_rdv::with('user') 
        //      ->orderBy('jours', 'asc')
          //    ->get();
       // return view('pasteur/gestion_rdv', compact('rdvs'));
    //}
    public function gestion_rdv(){
         $pasteur_id = Auth::id();
        $rdvs = P_rdv::with('user',function($q) use ($pasteur_id) {
        $q->where('id_user', $pasteur_id);
    })
              ->orderBy('jours', 'asc');
              
        return view('pasteur/gestion_rdv', compact('rdvs'));
    }

    public function past_dashboard(){
        return view('pasteur/past_dashboard');
    }
    public function reprogrammation(){
       $pasteur_id = Auth::id();

    // on récupère les demandes dont le rdv appartient au pasteur connecté
    // et dont le statut est 'reprogramme' 
    $reprogrammations = rdv_demande::whereHas('p_rdv', function($q) use ($pasteur_id) {
        $q->where('id_user', $pasteur_id);
    })
    ->whereIn('statut', ['reprogramme'])
    ->with(['croyant', 'p_rdv']) 
    ->orderBy('created_at', 'desc')
    ->get();


        return view('pasteur.reprogrammation', compact('reprogrammations'));
    }

    public function login(){
        return view('login');
    }
       
    //login 
    public function connexion(Request $request){
        // 1. Validation
        $request->validate([
            'login' => 'required',
            'password' => 'required'
        ]);

        // 2. Vérifier si c'est un téléphone ou un email
        $login = $request->login;

        $user = Utilisateur::where('telephone', $login)                
                ->first();

        if (!$user) {
            return back()->with('error', 'Utilisateur non trouvé.');
        }

        // 3. Vérification du mot de passe
        if (!Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Mot de passe incorrect.');
        }

        // 4. Vérification du rôle
        $role = $user->role()->first(); // utilisateur peut avoir 1 seul rôle

        if (!$role) {
            return back()->with('error', 'Aucun rôle attribué à cet utilisateur.');
        }

        // 5. Connexion Laravel
        Auth::login($user);

        // 6. Redirection selon le rôle
        switch ($role->libelle) {

            case 'admin':
                return redirect()->route('admin')
                    ->with('success', 'Connexion réussie (Admin)');
            
            case 'pasteur':
                return redirect()->route('past_dashboard')
                    ->with('success', 'Connexion réussie (Pasteur)');
            
            case 'croyant':
                return redirect()->route('croyant_dashboard')
                    ->with('success', 'Connexion réussie (Croyant)');
            
            default:
                return back()->with('error', 'Rôle inconnu.');
        }
    }
}
