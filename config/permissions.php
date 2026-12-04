<?php

return [
    'roles' => [
        'SUPER_ADMIN' => 'Super Administrator',
        'ADMIN' => 'Administrator',
        'CUSTOMER' => 'Customer',
    ],
    
    'role_hierarchy' => [
        'SUPER_ADMIN' => ['SUPER_ADMIN', 'ADMIN', 'CUSTOMER'],
        'ADMIN' => ['ADMIN'],
        'CUSTOMER' => ['CUSTOMER'],
    ],
    
    'permissions' => [
        'SUPER_ADMIN' => [
            'manage_website',
            'manage_cms',
            'manage_users',
            'manage_admins',
            'manage_materials',
            'manage_inventory',
            'manage_pricing_settings',
            'manage_settings',
            'view_all_orders',
            'review_orders',
            'view_reports',
        ],
        'ADMIN' => [
            'view_assigned_orders',
            'view_all_orders',
            'review_orders',
            'update_order_status',
            'view_customers',
        ],
        'CUSTOMER' => [
            'upload_designs',
            'view_own_designs',
            'create_orders',
            'view_own_orders',
            'view_profile',
            'update_profile',
        ],
    ],
];
