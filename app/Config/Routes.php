<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('home/index', 'Home::index');
$routes->get('home', 'Home::index');
$routes->get('/', 'Home::index');
$routes->get('([a-z]{2})', 'Home::index/$1');
$routes->get('home/testemail', 'Home::testEmail');

//rutas para acceder a tasks
$routes->get('tasks/index', 'Tasks::index');
$routes->get('tasks', 'Tasks::index');

//ruta para migrate
$routes->get('migrate', 'Migrate::index');

//registro individual 
$routes->get('tasks/show/(:num)', 'Tasks::show/$1');

//ruta para new
$routes->get('tasks/new', 'Tasks::new');
//ruta para create
$routes->post('tasks/create', 'Tasks::create');

//ruta para editar una tarea
$routes->get('tasks/edit/(:num)', 'Tasks::edit/$1');

//ruta para actualizat la tarea
$routes->post('tasks/update/(:num)', 'Tasks::update/$1');

//ruta para delete task
$routes->get('tasks/delete/(:num)', 'Tasks::delete/$1');

$routes->post('tasks/delete/(:num)', 'Tasks::delete/$1');
$routes->post('tasks/destroy/(:num)', 'Tasks::destroy/$1');


//ruta para Signup
$routes->group('{locale}', ['filter' => 'guest'], function($routes) {
    
    $routes->get('signup', 'Signup::new');
    $routes->post('signup/create', 'Signup::create');
    //ruta para signup a succes
    $routes->get('signup/success', 'Signup::success');
    $routes->get('signup/activate/(:alphanum)', 'Signup::activate/$1');

        //ruta para login en 
    $routes->get('login', 'Login::new');
    $routes->post('login/create', 'Login::create');
        //ruta para poder tener la posibilidad de cambiar contraseña 
    $routes->get('password/forgot', 'Password::forgot');
    $routes->post('password/processforgot', 'Password::processforgot');
    $routes->get('password/resetsent', 'Password::resetsent');
    //ruta para poder confirmar cambio de contraseña
    $routes->get('password/reset/(:segment)', 'Password::reset/$1');
    $routes->post('password/processreset/(:alphanum)', 'Password::processreset/$1');
    $routes->get('password/resetsuccess', 'Password::resetsuccess');

});


//delete session
$routes->get('/logout', 'Login::delete');

// login/showLogoutMessage
$routes->get('login/showLogoutMessage', 'Login::showLogoutMessage');

//rutas para admin/users
$routes->get('admin/users', 'Admin\Users::index');

$routes->get('admin/users/show/(:num)', 'Admin\Users::show/$1');

$routes->get('admin/users/new', 'Admin\Users::new');

$routes->post('admin/users/create', 'Admin\Users::create');

$routes->get('admin/users/edit/(:num)', 'Admin\Users::edit/$1');

$routes->post('admin/users/update/(:num)', 'Admin\Users::update/$1');

//ruta para delete
$routes->get('admin/users/delete/(:num)', 'Admin\Users::Delete/$1');
$routes->post('admin/users/delete/(:num)', 'Admin\Users::Delete/$1');
$routes->post('admin/users/destroy/(:num)', 'Admin\Users::destroy/$1');

//ruta para poder confirmar activación de cuenta para usuarios
$routes->get('signup/activate/(:segment)', 'Signup::activate/$1');

//ruta para  editar y ver el edit de cada profile
$routes->get('profile/show', 'Profile::show');
$routes->get('profile/edit', 'Profile::edit');

//ruta para poder actualizar datos de un usuario y para cambiar la contraseña 
$routes->post('profile/update', 'Profile::update');
$routes->get('profile/editpassword', 'Profile::editpassword');
$routes->post('profile/updatepassword', 'Profile::updatepassword');
//autenticacion
$routes->get('profile/authenticate', 'Profile::authenticate');
$routes->post('profile/processauthenticate', 'Profile::Processauthenticate'); 
//para subir foto de perfil 
$routes->get('profileimage/edit', 'Profileimage::edit');
$routes->post('profileimage/update', 'Profileimage::Update');

$routes->get('profile/image', 'Profile::Image');
// Mostrar confirmación de borrado
$routes->get('profileimage/delete', 'Profileimage::Delete');
$routes->get('profileimage/destroy', 'Profileimage::destroy');
$routes->post('profileimage/destroy', 'Profileimage::destroy');

//para search
$routes->get('tasks/search', 'Tasks::Search');





