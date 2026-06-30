<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index3.html" class="brand-link">
        <img src="<?=$assetDir?>/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">AdminLTE 3</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="<?=$assetDir?>/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="#" class="d-block">Alexander Pierce</a>
            </div>
        </div>

        <!-- SidebarSearch Form -->
        <!-- href be escaped -->
        <!-- <div class="form-inline">
            <div class="input-group" data-widget="sidebar-search">
                <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
                <div class="input-group-append">
                    <button class="btn btn-sidebar">
                        <i class="fas fa-search fa-fw"></i>
                    </button>
                </div>
            </div>
        </div> -->

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <?php
            echo \hail812\adminlte\widgets\Menu::widget([
                'items' => [
                    ['label' => 'Inicio', 'url' => ['/site/index'], 'icon' => 'home'],
                    ['label' => 'Login', 'url' => ['site/login'], 'icon' => 'sign-in-alt', 'visible' => Yii::$app->user->isGuest],
                    [
                        'label' => 'Tablas', 
                        'icon' => 'table', 
                        'items' => [
                            ['label' => 'Facultades', 'url' => ['/facultad/index'], 'icon' => 'building'],
                            ['label' => 'Escuelas Profesionales', 'url' => ['/escuela/index'], 'icon' => 'graduation-cap'],
                            ['label' => 'Planes de Estudio', 'url' => ['/plan/index'], 'icon' => 'book'],
                        ]
                    ],
                    [
                        'label' => 'Seguridad', 
                        'icon' => 'shield-alt', 
                        'visible' => Yii::$app->user->can('admin'),
                        'items' => [
                            ['label' => 'Usuarios', 'url' => ['/user/index'], 'icon' => 'users'],
                            ['label' => 'Rutas', 'url' => ['/admin/route'], 'icon' => 'route'],
                            ['label' => 'Permisos', 'url' => ['/admin/permission'], 'icon' => 'key'],
                            ['label' => 'Roles', 'url' => ['/admin/role'], 'icon' => 'user-shield'],
                            ['label' => 'Asignaciones', 'url' => ['/admin/assignment'], 'icon' => 'user-check'],
                        ]
                    ],
                ],
            ]);
            ?>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>