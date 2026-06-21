<?php
// routes files
require 'locations-routes.php';
require 'users-routes.php';
require 'registration-routes.php';

///// Public pages (no login required)
// login page
$app->get('/', 'AuthController@login');
$app->post('/', 'AuthController@loginPost');

// Protected routes (login required)
$app->group(['AuthMiddleware'], function($app) {
    $app->post('/keepalive', 'AuthController@keepAlive');
    $app->get('/logout', 'AuthController@logout');

    // lookups
    $app->get('/getAllLookup', 'LookupController@getAllLookup');
    $app->get('/getCivilStatus', 'LookupController@getCivilStatus');
    $app->get('/getGovId', 'LookupController@getGovId');
    $app->get('/getEducation', 'LookupController@getEducation');
});

/* Sample Protected pages (must be logged in)
$app->get('/', 'HomeController@index', [ 'AuthMiddleware' ]);
$app->get('/logout', 'AuthController@logout');
$app->get('/about', 'HomeController@about', [ 'AuthMiddleware' ]);
$app->get('/users', 'UserController@index', [ 'AuthMiddleware' ]);
$app->get('/user', 'UserController@user', [ 'AuthMiddleware' ]);
//or
$app->group(['AuthMiddleware'], function($app) {
    $app->get('/', 'HomeController@index');
    $app->get('/farmers', 'FarmerController@index');
    $app->get('/about', 'HomeController@viewAbout');
});
*/

/* SAMPLE Role Middleware usage

// Minimum role hierarchy (ENCODER and above)
$app->get('/encoder/dashboard', 'EncoderController@index', [
    'AuthMiddleware',
    'RoleMiddleware:requiredRole=ENCODER'
]);

// Specific roles only
$app->get('/special/report', 'ReportController@index', [
    'AuthMiddleware',
    'RoleMiddleware:allowedRoles=VALIDATOR,REGION'
]);

*/

/* AJAX Example
// from view file
const postData = {
    name: "Test",
    email: "test@example.com"
};
$.ajax({
    url: '/save-data',
    type: 'POST',
    data: postData,
    success: function(res) {
        const data = JSON.parse(res);
        alert(data.message); // show confirmation
    },
    error: function() {
        alert('Something went wrong!');
    }
});
//
$app->post('/save-data', 'DataController@saveData', ['AuthMiddleware']);

///////////////////////// REST-Style Routes and Controller Example //////////////////////////
// Route
$app->get('/farmers', 'FarmerController@index');
$app->post('/farmers', 'FarmerController@create');
$app->patch('/farmers/{id}', 'FarmerController@update');
$app->delete('/farmers/{id}', 'FarmerController@delete');

$app->get('/farmers/{id}', 'FarmerController@show');

// Routes with middleware
$app->group(['RoleMiddleware:requiredRole=REGION'], function($app) {

    $app->get('/users', 'UserController@index');

    $app->get('/getAllUsers', 'UserController@getAllUsers');
    $app->get('/getUsersDataTables', 'UserController@getUsersDataTables');

    // REST-style example
    $app->patch('/users/{id}', 'UserController@update');
});

// Controler
public function update($id)
{
    echo "Updating farmer: " . $id;
}

// AJAX
$.ajax({
    url: '/farmers/123',
    type: 'PATCH',
    data: {
        name: 'Juan Dela Cruz'
    }
});

*/