<?php

use Illuminate\Support\Facades\Route;
use Made\CmsPackage\Content\Models\Page;

// Every page of the CMS, the home page (/) included, at each address no route above claims.
// This stays the last route: routes below it are never reached.
Route::madeCms(fn (Page $page) => view('page', ['page' => $page]));
