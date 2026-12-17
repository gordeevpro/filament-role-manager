<?php

return [
    'navigation' => [
        'label' => 'Roles',
        'model' => 'role',
        'plural' => 'Roles',
    ],
    'section' => 'What each role can do. Built-in roles cannot be deleted; you can add your own.',
    'create_description' => 'Name the role and choose what it can do. Roles are given to users on their profile.',
    'custom_role' => 'Custom role: permissions are set by hand.',
    'table' => [
        'role' => 'Role',
        'users' => 'Users',
        'permissions' => 'Permissions',
        'all' => 'All',
        'updated_at' => 'Updated',
    ],
    'super_admin' => [
        'label' => 'Super admin',
        'description' => 'Full access to everything, including roles and permissions.',
        'heading' => 'This role has every permission',
        'body' => 'The super admin sees and changes everything. Permissions of new sections are added automatically, so there is nothing to set here.',
    ],
    'form' => [
        'about' => 'Role',
        'name' => 'Name',
        'name_help' => 'How the role appears in the role list and on a user profile.',
        'built_in' => 'Built-in role: the name cannot be changed and the role cannot be deleted.',
    ],
    'editor' => [
        'heading' => 'What the role can do',
        'description' => 'Choose an access level for each section. Open the counter in a section row for the exact permissions.',
        'all' => 'All sections at once',
        'level_for' => 'Access level: :section',
        'details' => 'Exact permissions: :section',
        'count' => ':granted of :total',
        'custom' => 'Custom',
    ],
    'levels' => [
        'none' => 'None',
        'view' => 'View',
        'edit' => 'Edit',
        'full' => 'All',
    ],
    'level_hints' => [
        'none' => 'The section is hidden',
        'view' => 'Sees records and changes nothing',
        'edit' => 'Creates, edits and deletes, except permanent deletion',
        'full' => 'Every action in the section',
    ],
    'actions' => [
        'viewAny' => 'Sees the section and its list',
        'view' => 'Opens a record',
        'create' => 'Creates records',
        'update' => 'Edits records',
        'delete' => 'Deletes a record',
        'deleteAny' => 'Deletes several records at once',
        'restore' => 'Restores a deleted record',
        'restoreAny' => 'Restores several records at once',
        'forceDelete' => 'Deletes a record permanently',
        'forceDeleteAny' => 'Deletes several records permanently',
        'replicate' => 'Duplicates a record',
        'reorder' => 'Changes the order of records',
    ],
    'details' => [
        'label' => 'What the role can do in this section',
        'description' => 'The change is applied to the role when you save it.',
        'apply' => 'Done',
    ],
    'groups' => [
        'dashboard' => 'Dashboard',
        'actions' => 'Separate actions',
        'other' => 'Other',
    ],
    'hints' => [
        'widget' => 'Block on the panel home page',
    ],
    'defaults' => [
        'action' => 'Restore default permissions',
        'done' => 'Default permissions are filled in',
        'save' => 'Save the role to apply them.',
    ],
    'delete' => [
        'users' => 'Users with this role: :count. After the role is deleted they lose its permissions.',
    ],
    'console' => [
        'description' => 'Creates the permissions of the panel sections, pages, widgets and custom actions and gives the super admin every permission. Deletes nothing.',
        'done' => 'Permissions are ready. New permissions: :created. Added to the super admin: :granted.',
    ],
];
