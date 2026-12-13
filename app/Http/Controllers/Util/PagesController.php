<?php

namespace App\Http\Controllers\Util;

use App\Http\Controllers\Controller;

class PagesController extends Controller
{
	public function showSample()
	{
		return view("app.sample.home");
	}

	public function showMentee()
	{
		return view("app.sample.mentee");
	}

	public function showSampleLogin()
	{
		return view("app.sample.login");
	}
}
