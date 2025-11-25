<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FAQController extends Controller
{
    /**
     * Shows the 'Get In Touch' page
     */
    public function index()
    {
        return view('customer.FAQ.index');
    }

    /**
     * Shows the 'Frequently Asked Questions' page
     */
    public function faqs()
    {
        return view('customer.FAQ.frequentlyaskedquestions');
    }
}
