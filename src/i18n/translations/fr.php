<?php
// Aide de l'IA pour générer les traductions et les paires clé-valeur.
/* Ce fichier retourne un tableau associatif contenant les traductions,
organisées par catégories et identifiées par des clés. Ces clés sont
ensuite utilisées dans les différentes pages publiques de l'application 
afin d'afficher les textes dans la langue sélectionnée par l'utilisateur.*/
return [
    'nav' => [
        'home' => 'Accueil',
        'dashboard' => 'Tableau de bord',
        'projects' => 'Projets',
        'tasks' => 'Tâches',
        'profile' => 'Mon profil',
        'login' => 'Se connecter',
        'register' => 'Créer un compte',
        'logout' => 'Déconnexion',
    ],

    'choose_language' => 'Choisir la langue',
    'change_language' => 'Changer la langue',

    'footer' => [
        'copyright' => 'Un projet réalisé dans le cadre du cours',
        'taught_at' => 'enseigné à la',
    ],

    'meta' => [
        'description' => 'TeamBoard - Votre application web de gestion de projets',
    ],

    'home' => [
        'title' => 'TeamBoard - Accueil',
        'description' => "TeamBoard - Votre application web de gestion de projets - Page d'accueil",
    ],

    'auth' => [
        'title' => 'TeamBoard - Authentification',
        'description' => 'TeamBoard - Votre application web de gestion de projets - Authentification',
    ],

    'dashboard' => [
        'title' => 'TeamBoard - Tableau de bord',
        'description' => 'TeamBoard - Votre tableau de bord',
    ],

    'profile' => [
        'title' => 'TeamBoard - Mon profil',
        'description' => 'TeamBoard - Votre application web de gestion de projets - Mon profil',
    ],

    'project' => [
        'title' => 'TeamBoard - Nouveau projet',
        'description' => 'TeamBoard - Votre application web de gestion de projets - Nouveau projet',
    ],

    'task' => [
        'title' => 'TeamBoard - Nouvelle tâche',
        'description' => 'TeamBoard - Votre application web de gestion de projets - Nouvelle tâche',
    ],

    'home_content' => [
        'presentation_title' => 'Présentation de TeamBoard',
        'presentation_text' => 'TeamBoard est une application web de gestion de projets et de tâches destinée aux petites équipes. Son objectif est de centraliser le suivi de vos projets et de vos tâches dans une interface simple et claire.',

        'functioning_title' => 'Fonctionnement général',
        'manager' => 'Manager : Crée, modifie et supprime les projets et les tâches, et les assigne aux collaborateurs.',
        'collaborator' => 'Collaborateur : Consulte les projets auxquels il a accès, suit les tâches qui lui sont assignées et met à jour leur statut.',

        'features_title' => 'Principales fonctionnalités',
        'progress' => 'Suivi de l’état d’avancement des projets et des tâches (À faire, En cours, Terminé).',
        'deadlines' => 'Gestion des échéances et des priorités (Faible, Urgente).',
        'dashboard' => 'Tableau de bord personnalisé avec aperçu des échéances dans les 7 prochains jours.',
        'notifications' => 'Notifications par e-mail lors de l’assignation d’une tâche.',

        'access_title' => 'Accès à l’application',
        'access_dashboard' => 'Accéder au tableau de bord',
        'logout' => 'Se déconnecter',
        'login' => 'Connexion',
        'register' => 'Création de compte',
    ],

    'auth_content' => [
        // Messages d'erreur et de succès
        'required_fields' => 'Tous les champs sont obligatoires.',
        'invalid_email' => "L'adresse e-mail n'est pas valide.",
        'email_exists' => 'Cette adresse e-mail est déjà associée à un compte.',
        'register_success' => 'Compte créé avec succès ! Vous pouvez maintenant vous connecter.',
        'register_error' => 'Erreur lors de la création du compte.',
        'login_required' => 'Veuillez renseigner votre adresse e-mail et votre mot de passe.',
        'login_error' => 'Adresse e-mail ou mot de passe incorrect.',
        'register_title' => 'Créer un compte',
        'login_title' => 'Connexion',

        'name' => 'Nom :',
        'email' => 'Adresse e-mail :',
        'password' => 'Mot de passe :',

        'signup_button' => "S'inscrire",
        'login_button' => 'Se connecter',

        'already_account' => 'Déjà un compte ?',
        'no_account' => 'Pas encore de compte ?',
        'create_account' => 'Créer un compte',

    ],

    'dashboard_content' => [
        'greeting' => 'Bonjour',
        'overview' => 'Vue d’ensemble',

        'total_projects' => 'Total des projets :',
        'tasks_todo' => 'Tâches à faire :',
        'tasks_in_progress' => 'Tâches en cours :',
        'tasks_completed' => 'Tâches terminées :',

        'upcoming_deadlines' => 'Échéances des 7 prochains jours',
        'task' => 'Tâche',
        'project' => 'Projet',
        'deadline' => 'Échéance',
        'priority' => 'Priorité',
        'status' => 'Statut',

        'no_upcoming_tasks' => 'Aucune échéance prévue dans les 7 prochains jours.',

        'my_projects' => 'Mes projets',
        'no_projects' => 'Aucun projet à afficher.',

        'management' => 'Gestion',
        'new_project' => 'Nouveau projet',
        'new_task' => 'Nouvelle tâche',
    ],

    'task_values' => [
        'todo' => 'À faire',
        'in_progress' => 'En cours',
        'completed' => 'Terminé',

        'low' => 'Faible',
        'urgent' => 'Urgente',
    ],

    'profile_content' => [
        'edit_title' => 'Modifier mon profil',
        'name' => 'Nom :',
        'email' => 'Adresse e-mail :',
        'save' => 'Enregistrer les modifications',
        'cancel' => 'Annuler',
        'my_profile' => 'Mon profil',
        'edit_profile' => 'Modifier mon profil',

        'required_fields' => 'Tous les champs sont obligatoires.',
        'name_too_long' => 'Le nom ne peut pas dépasser 20 caractères.',
        'invalid_email' => "L'adresse e-mail n'est pas valide.",
        'email_used' => 'Cette adresse e-mail est déjà associée à un autre compte.',
        'success' => 'Votre profil a été modifié avec succès.',
        'update_error' => 'Erreur lors de la modification du profil.',
    ],

    'project_content' => [
        'create_title' => 'Créer un nouveau projet',
        'project_name' => 'Nom du projet :',
        'description' => 'Description :',
        'status' => 'Statut :',
        'choose_status' => '-- Choisir un statut --',
        'create_button' => 'Créer le projet',
        'back_dashboard' => 'Retour au tableau de bord',

        'required_fields' => 'Le nom et le statut du projet sont obligatoires.',
        'invalid_status' => 'Le statut sélectionné est invalide.',
        'status_not_found' => "Le statut sélectionné n'existe pas.",
        'creation_error' => 'Erreur lors de la création du projet.',
        'list_title' => 'Liste des projets',
        'edit_title' => 'Modifier le projet',
        'save_button' => 'Enregistrer les modifications',
        'view_button' => 'Voir',
        'edit_button' => 'Modifier',
        'delete_button' => 'Supprimer',
        'delete_confirm' => 'Voulez-vous vraiment supprimer ce projet ?',
        'actions' => 'Actions',
        'creation_date' => 'Date de création :',
        'no_description' => 'Aucune description.',
        'tasks_title' => 'Tâches du projet',
        'assigned_to' => 'Assigné à',
        'unassigned' => 'Non assigné',
        'no_tasks' => 'Aucune tâche associée à ce projet.',
        'back_list' => 'Retour à la liste des projets',
        'not_found' => "Le projet demandé n'existe pas.",
        'created_success' => 'Le projet a été créé avec succès.',
        'updated_success' => 'Le projet a été modifié avec succès.',
        'deleted_success' => 'Le projet a été supprimé avec succès.',
        'update_error' => 'Erreur lors de la modification du projet.',
        'delete_error' => 'Erreur lors de la suppression du projet.',
        'delete_has_tasks' => 'Impossible de supprimer ce projet car il contient encore des tâches.',
    ],

    'task_content' => [
        'create_title' => 'Créer une nouvelle tâche',
        'task_title' => 'Titre de la tâche :',
        'description' => 'Description :',
        'due_date' => "Date d'échéance :",
        'project' => 'Projet :',
        'choose_project' => '-- Choisir un projet --',
        'assign_user' => 'Assigner à un utilisateur (optionnel) :',
        'no_user' => '-- Aucun utilisateur --',
        'priority' => 'Priorité :',
        'choose_priority' => '-- Choisir une priorité --',
        'status' => 'Statut :',
        'choose_status' => '-- Choisir un statut --',
        'create_button' => 'Créer la tâche',
        'back_dashboard' => 'Retour au tableau de bord',

        'required_fields' => 'Veuillez remplir tous les champs obligatoires.',
        'project_not_found' => "Le projet sélectionné n'existe pas.",
        'user_not_found' => "L'utilisateur sélectionné n'existe pas.",
        'priority_not_found' => 'La priorité sélectionnée n’existe pas.',
        'status_not_found' => 'Le statut sélectionné n’existe pas.',
        'creation_error' => 'Erreur lors de la création de la tâche.',
        'list_title' => 'Liste des tâches',
        'my_tasks_title' => 'Mes tâches',
        'edit_title' => 'Modifier la tâche',
        'save_button' => 'Enregistrer les modifications',
        'view_button' => 'Voir',
        'edit_button' => 'Modifier',
        'delete_button' => 'Supprimer',
        'delete_confirm' => 'Voulez-vous vraiment supprimer cette tâche ?',
        'update_status_button' => 'Mettre à jour le statut',
        'actions' => 'Actions',
        'creation_date' => 'Date de création :',
        'no_description' => 'Aucune description.',
        'unassigned' => 'Non assigné',
        'no_tasks' => 'Aucune tâche disponible.',
        'back_list' => 'Retour à la liste des tâches',
        'not_found' => "La tâche demandée n'existe pas.",
        'created_success' => 'La tâche a été créée avec succès.',
        'updated_success' => 'La tâche a été modifiée avec succès.',
        'status_updated_success' => 'Le statut de la tâche a été mis à jour.',
        'deleted_success' => 'La tâche a été supprimée avec succès.',
        'update_error' => 'Erreur lors de la modification de la tâche.',
        'delete_error' => 'Erreur lors de la suppression de la tâche.',
    ],

    'email_notifications' => [
        'task_subject' => 'Nouvelle tâche assignée - TeamBoard',
        'task_greeting' => 'Bonjour %s !',
        'task_assigned' => 'Une nouvelle tâche vient de vous être assignée.',
        'task_label' => 'Tâche :',
        'task_footer' => 'Connectez-vous à TeamBoard pour consulter les détails.',
    ],


];
