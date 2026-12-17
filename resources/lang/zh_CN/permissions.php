<?php

return [
    'navigation' => [
        'label' => '角色',
        'model' => '角色',
        'plural' => '角色',
    ],
    'section' => '每个角色能做什么。内置角色不能删除，可以添加自己的角色。',
    'create_description' => '为角色命名并选择它能做什么。在用户资料中为用户分配角色。',
    'custom_role' => '自定义角色：权限需手动设置。',
    'table' => [
        'role' => '角色',
        'users' => '用户',
        'permissions' => '权限',
        'all' => '全部',
        'updated_at' => '更新时间',
    ],
    'super_admin' => [
        'label' => '超级管理员',
        'description' => '拥有全部访问权限，包括角色和权限。',
        'heading' => '此角色拥有全部权限',
        'body' => '超级管理员可以查看和修改一切。新栏目的权限会自动添加，因此这里无需设置。',
    ],
    'form' => [
        'about' => '角色',
        'name' => '名称',
        'name_help' => '角色在角色列表和用户资料中显示的名称。',
        'built_in' => '内置角色：名称不可更改，也不能删除。',
    ],
    'editor' => [
        'heading' => '角色能做什么',
        'description' => '为每个栏目选择访问级别。点击栏目行中的计数可查看具体权限。',
        'all' => '一次设置所有栏目',
        'level_for' => '访问级别：:section',
        'details' => '具体权限：:section',
        'count' => ':granted / :total',
        'custom' => '自定义',
    ],
    'levels' => [
        'none' => '无',
        'view' => '查看',
        'edit' => '编辑',
        'full' => '全部',
    ],
    'level_hints' => [
        'none' => '栏目隐藏',
        'view' => '查看记录，不做修改',
        'edit' => '创建、编辑和删除，但不能永久删除',
        'full' => '栏目的全部操作',
    ],
    'actions' => [
        'viewAny' => '查看栏目和列表',
        'view' => '打开记录',
        'create' => '创建记录',
        'update' => '编辑记录',
        'delete' => '删除记录',
        'deleteAny' => '批量删除记录',
        'restore' => '恢复已删除的记录',
        'restoreAny' => '批量恢复记录',
        'forceDelete' => '永久删除记录',
        'forceDeleteAny' => '批量永久删除记录',
        'replicate' => '复制记录',
        'reorder' => '调整记录顺序',
    ],
    'details' => [
        'label' => '角色在此栏目中能做什么',
        'description' => '保存角色后更改生效。',
        'apply' => '完成',
    ],
    'groups' => [
        'dashboard' => '首页',
        'actions' => '单独操作',
        'other' => '其他',
    ],
    'hints' => [
        'widget' => '面板首页上的模块',
    ],
    'defaults' => [
        'action' => '恢复默认权限',
        'done' => '已填入默认权限',
        'save' => '保存角色后生效。',
    ],
    'delete' => [
        'users' => '拥有此角色的用户：:count。删除角色后，他们将失去该角色的权限。',
    ],
    'console' => [
        'description' => '创建面板栏目、页面、小组件与自定义操作的权限，并为超级管理员分配全部权限。不会删除任何内容。',
        'done' => '权限已就绪。新增权限：:created。为超级管理员添加：:granted。',
    ],
];
