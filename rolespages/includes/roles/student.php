<?php

// Shared labels, assets, sidebar links, and page titles for the Student portal.
return [
    'name' => 'Student',
    'roleLabel' => 'STUDENT PORTAL',
    'workspaceLabel' => 'STUDENT PORTAL',
    'stylesheet' => 'student.css',
    'script' => 'student.js',
    'initials' => 'JD',
    'displayName' => 'Juan Dela Cruz',
    'accountLabel' => 'Student',
    'navigation' => [
        ['heading' => 'MAIN'],
        ['id' => 'dashboard', 'label' => 'Dashboard', 'icon' => '▦'],
        ['id' => 'equipment', 'label' => 'Equipment Catalog', 'icon' => '▤'],
        ['id' => 'borrow', 'label' => 'Borrow Equipment', 'icon' => '+'],
        ['heading' => 'MY BORROWINGS'],
        ['id' => 'my-requests', 'label' => 'My Borrowing Requests', 'icon' => '▣'],
        ['id' => 'my-borrowed', 'label' => 'My Borrowed Equipment', 'icon' => '⇧'],
        ['id' => 'return-status', 'label' => 'Return Status', 'icon' => '↩'],
        ['id' => 'history', 'label' => 'Borrowing History', 'icon' => '◴'],
        ['heading' => 'ACCOUNT'],
        ['id' => 'notifications', 'label' => 'Notifications', 'icon' => '♧'],
        ['id' => 'profile', 'label' => 'My Profile', 'icon' => '○'],
    ],
    'pages' => [
        'dashboard' => ['Dashboard', 'Welcome to BITE. Monitor your equipment borrowing activity.'],
        'equipment' => ['Equipment Catalog', 'Browse school equipment and check availability.'],
        'equipment-details' => ['Equipment Details', 'Review equipment information before submitting a request.'],
        'borrow' => ['Borrow Equipment', 'Submit a request to borrow school equipment.'],
        'my-requests' => ['My Borrowing Requests', 'Track the status of your submitted requests.'],
        'my-borrowed' => ['My Borrowed Equipment', 'View equipment currently issued to you.'],
        'return-status' => ['Return Status', 'Check the status of your equipment returns.'],
        'history' => ['Borrowing History', 'Review your previous borrowing transactions.'],
        'profile' => ['My Profile', 'View your student account information.'],
        'notifications' => ['Notifications', 'View updates about your borrowing requests and returns.'],
    ],
];
