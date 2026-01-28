<?php
session_start();

define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');

require BASE_PATH . '/config/config.php';
require BASE_PATH . '/app/core/DB.php';
require BASE_PATH . '/app/core/helpers.php';
require BASE_PATH . '/app/core/Router.php';
require BASE_PATH . '/app/core/Controller.php';

$router = new Router();

/* ===== Dashboard ===== */
$router->get('/', 'DashboardController@index');
$router->get('/test-db', 'DashboardController@testDb');

/* ===== Buildings / Units ===== */
$router->get('/buildings', 'BuildingsController@index');
$router->post('/buildings/create', 'BuildingsController@create');

$router->get('/units', 'UnitsController@index');
$router->post('/units/create', 'UnitsController@create');

/* ===== Owners ===== */
$router->post('/owners/create', 'OwnersController@create');

/* ===== Occupancies / Contracts ===== */
$router->get('/occupancies/show', 'OccupanciesController@show');
$router->post('/occupancies/create', 'OccupanciesController@create');
$router->post('/occupancies/regenerate-token', 'OccupanciesController@regenerateToken'); // ✅ regenerate portal token

/* ===== Payments / Receipts ===== */
$router->post('/payments/create', 'PaymentsController@create');
$router->get('/receipts/installment', 'ReceiptsController@installment');

/* ===== Settings ===== */
$router->get('/settings', 'SettingsController@index');
$router->post('/settings/save', 'SettingsController@save');

/* ===== Settlements ===== */
$router->get('/settlements', 'SettlementsController@index');
$router->get('/settlements/details', 'SettlementsController@details');
$router->get('/settlements/print', 'SettlementsController@print');
$router->post('/settlements/addTransfer', 'SettlementsController@addTransfer');
$router->post('/settlements/deleteTransfer', 'SettlementsController@deleteTransfer');
$router->post('/settlements/deleteExpense', 'SettlementsController@deleteExpense');
$router->post('/settlements/reset', 'SettlementsController@reset');
$router->post('/settlements/lock', 'SettlementsController@lock');
$router->post('/settlements/unlock', 'SettlementsController@unlock');


/* ===== Tenant Portal (Token) ===== */
$router->get('/tenant/enter', 'TenantPortalController@enter');
$router->get('/tenant/dashboard', 'TenantPortalController@dashboard');
$router->get('/tenant/requests', 'TenantPortalController@requests');
$router->post('/tenant/createRequest', 'TenantPortalController@createRequest');
$router->get('/tenant/logout', 'TenantPortalController@logout');
$router->get('/tenant/invalid', 'TenantPortalController@invalid');

/* ===== Admin Requests ===== */
$router->get('/requests', 'RequestsController@index');
$router->get('/requests/show', 'RequestsController@show');
$router->post('/requests/updateStatus', 'RequestsController@updateStatus');


/* ===== API ===== */
$router->get('/api/search', 'ApiController@search');

/* ===== Reports / Tools ===== */
$router->get('/reports/expiring', 'ReportsController@expiring');
$router->get('/reminders', 'RemindersController@index');
$router->get('/message_templates', 'MessageTemplatesController@index');
$router->get('/system/health', 'SystemController@health');
$router->dispatch();
