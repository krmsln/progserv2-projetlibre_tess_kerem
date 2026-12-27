<?php
// Aide de l'IA pour générer les traductions et les paires clé-valeur.
/* Ce fichier retourne un tableau associatif contenant les traductions,
organisées par catégories et identifiées par des clés. Ces clés sont
ensuite utilisées dans les différentes pages publiques de l'application 
afin d'afficher les textes dans la langue sélectionnée par l'utilisateur.*/
return [
    'nav' => [
        'home' => 'Home',
        'dashboard' => 'Dashboard',
        'projects' => 'Projects',
        'tasks' => 'Tasks',
        'profile' => 'My profile',
        'login' => 'Log in',
        'register' => 'Create an account',
        'logout' => 'Log out'
    ],

    'choose_language' => 'Choose language',
    'change_language' => 'Change language',

    'footer' => [
        'copyright' => 'A project created as part of the course',
        'taught_at' => 'taught at',
    ],

    'meta' => [
        'description' => 'TeamBoard - Your project management web application',
    ],

    'home' => [
        'title' => 'TeamBoard - Home',
        'description' => 'TeamBoard - Your project management web application - Home page',
    ],

    'auth' => [
        'title' => 'TeamBoard - Authentication',
        'description' => 'TeamBoard - Your project management web application - Authentication',
    ],

    'dashboard' => [
        'title' => 'TeamBoard - Dashboard',
        'description' => 'TeamBoard - Your dashboard',
    ],

    'profile' => [
        'title' => 'TeamBoard - My profile',
        'description' => 'TeamBoard - Your project management web application - My profile',
    ],

    'project' => [
        'title' => 'TeamBoard - New project',
        'description' => 'TeamBoard - Your project management web application - New project',
    ],

    'task' => [
        'title' => 'TeamBoard - New task',
        'description' => 'TeamBoard - Your project management web application - New task',
    ],
    'home_content' => [
        'presentation_title' => 'About TeamBoard',
        'presentation_text' => 'TeamBoard is a web application for project and task management designed for small teams. Its goal is to centralize the tracking of your projects and tasks in a simple and clear interface.',

        'functioning_title' => 'How it works',
        'manager' => 'Manager: Creates, modifies and deletes projects and tasks, and assigns them to team members.',
        'collaborator' => 'Collaborator: Views the projects they have access to, follows their assigned tasks and updates their status.',

        'features_title' => 'Main features',
        'progress' => 'Track the progress of projects and tasks (To do, In progress, Completed).',
        'deadlines' => 'Manage deadlines and priorities (Low, Urgent).',
        'dashboard' => 'Personalized dashboard with an overview of deadlines for the next 7 days.',
        'notifications' => 'Email notifications when a task is assigned.',

        'access_title' => 'Access to the application',
        'access_dashboard' => 'Go to the dashboard',
        'logout' => 'Log out',
        'login' => 'Log in',
        'register' => 'Create an account',
    ],

    'auth_content' => [
        // Error and success messages
        'required_fields' => 'All fields are required.',
        'invalid_email' => 'The email address is not valid.',
        'email_exists' => 'This email address is already associated with an account.',
        'register_success' => 'Account created successfully! You can now log in.',
        'register_error' => 'An error occurred while creating the account.',
        'login_required' => 'Please enter your email address and password.',
        'login_error' => 'Incorrect email address or password.',

        'register_title' => 'Create an account',
        'login_title' => 'Log in',

        'name' => 'Name:',
        'email' => 'Email address:',
        'password' => 'Password:',

        'signup_button' => 'Sign up',
        'login_button' => 'Log in',

        'already_account' => 'Already have an account?',
        'no_account' => "Don't have an account yet?",
        'create_account' => 'Create an account',
    ],

    'dashboard_content' => [
        'greeting' => 'Hello',
        'overview' => 'Overview',

        'total_projects' => 'Total projects:',
        'tasks_todo' => 'Tasks to do:',
        'tasks_in_progress' => 'Tasks in progress:',
        'tasks_completed' => 'Completed tasks:',

        'upcoming_deadlines' => 'Deadlines for the next 7 days',
        'task' => 'Task',
        'project' => 'Project',
        'deadline' => 'Deadline',
        'priority' => 'Priority',
        'status' => 'Status',

        'no_upcoming_tasks' => 'No deadlines scheduled for the next 7 days.',

        'my_projects' => 'My projects',
        'no_projects' => 'No projects to display.',

        'management' => 'Management',
        'new_project' => 'New project',
        'new_task' => 'New task',
    ],

    'task_values' => [
        'todo' => 'To do',
        'in_progress' => 'In progress',
        'completed' => 'Completed',

        'low' => 'Low',
        'urgent' => 'Urgent',
    ],

    'profile_content' => [
        'edit_title' => 'Edit my profile',
        'name' => 'Name:',
        'email' => 'Email address:',
        'save' => 'Save changes',
        'cancel' => 'Cancel',
        'my_profile' => 'My profile',
        'edit_profile' => 'Edit my profile',

        'required_fields' => 'All fields are required.',
        'name_too_long' => 'The name cannot exceed 20 characters.',
        'invalid_email' => 'The email address is not valid.',
        'email_used' => 'This email address is already associated with another account.',
        'success' => 'Your profile has been updated successfully.',
        'update_error' => 'An error occurred while updating the profile.',
    ],

    'project_content' => [
        'create_title' => 'Create a new project',
        'project_name' => 'Project name:',
        'description' => 'Description:',
        'status' => 'Status:',
        'choose_status' => '-- Choose a status --',
        'create_button' => 'Create project',
        'back_dashboard' => 'Back to dashboard',

        'required_fields' => 'The project name and status are required.',
        'invalid_status' => 'The selected status is invalid.',
        'status_not_found' => 'The selected status does not exist.',
        'creation_error' => 'An error occurred while creating the project.',
        'list_title' => 'Project list',
        'edit_title' => 'Edit project',
        'save_button' => 'Save changes',
        'view_button' => 'View',
        'edit_button' => 'Edit',
        'delete_button' => 'Delete',
        'delete_confirm' => 'Are you sure you want to delete this project?',
        'actions' => 'Actions',
        'creation_date' => 'Creation date:',
        'no_description' => 'No description.',
        'tasks_title' => 'Project tasks',
        'assigned_to' => 'Assigned to',
        'unassigned' => 'Unassigned',
        'no_tasks' => 'No tasks associated with this project.',
        'back_list' => 'Back to project list',
        'not_found' => 'The requested project does not exist.',
        'created_success' => 'The project was created successfully.',
        'updated_success' => 'The project was updated successfully.',
        'deleted_success' => 'The project was deleted successfully.',
        'update_error' => 'An error occurred while updating the project.',
        'delete_error' => 'An error occurred while deleting the project.',
        'delete_has_tasks' => 'Cannot delete this project because it still contains tasks.',
    ],

    'task_content' => [
        'create_title' => 'Create a new task',
        'task_title' => 'Task title:',
        'description' => 'Description:',
        'due_date' => 'Due date:',
        'project' => 'Project:',
        'choose_project' => '-- Choose a project --',
        'assign_user' => 'Assign to a user (optional):',
        'no_user' => '-- No user --',
        'priority' => 'Priority:',
        'choose_priority' => '-- Choose a priority --',
        'status' => 'Status:',
        'choose_status' => '-- Choose a status --',
        'create_button' => 'Create task',
        'back_dashboard' => 'Back to dashboard',

        'required_fields' => 'Please fill in all required fields.',
        'project_not_found' => 'The selected project does not exist.',
        'user_not_found' => 'The selected user does not exist.',
        'priority_not_found' => 'The selected priority does not exist.',
        'status_not_found' => 'The selected status does not exist.',
        'creation_error' => 'An error occurred while creating the task.',
        'list_title' => 'Task list',
        'my_tasks_title' => 'My tasks',
        'edit_title' => 'Edit task',
        'save_button' => 'Save changes',
        'view_button' => 'View',
        'edit_button' => 'Edit',
        'delete_button' => 'Delete',
        'delete_confirm' => 'Are you sure you want to delete this task?',
        'update_status_button' => 'Update status',
        'actions' => 'Actions',
        'creation_date' => 'Creation date:',
        'no_description' => 'No description.',
        'unassigned' => 'Unassigned',
        'no_tasks' => 'No tasks available.',
        'back_list' => 'Back to task list',
        'not_found' => 'The requested task does not exist.',
        'created_success' => 'The task was created successfully.',
        'updated_success' => 'The task was updated successfully.',
        'status_updated_success' => 'The task status was updated.',
        'deleted_success' => 'The task was deleted successfully.',
        'update_error' => 'An error occurred while updating the task.',
        'delete_error' => 'An error occurred while deleting the task.',
    ],

    'email_notifications' => [
        'task_subject' => 'New task assigned - TeamBoard',
        //Le %s dans task_greeting est un emplacement réservé au nom du collaborateur. Nous utiliserons sprintf() pour le remplacer.
        
        'task_greeting' => 'Hello %s!',
        'task_assigned' => 'A new task has just been assigned to you.',
        'task_label' => 'Task:',
        'task_footer' => 'Log in to TeamBoard to view the details.',
    ],
];
