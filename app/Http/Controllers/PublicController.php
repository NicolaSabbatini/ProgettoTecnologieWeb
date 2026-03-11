<?php

namespace App\Http\Controllers;

use App\Models\Resources\Faq;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    protected $_faqModel;

    public function __construct() {
        $this->_faqModel = new Faq;
    }

    public function showPubblica() : View {
        return view('pubblica/public');
    }

    public function showChi() : View {
        return view('pubblica/chi');
    }

    public function showDove() : View {
        return view('pubblica/dove');
    }


    public function showMedici() : View {
        return view('pubblica/medici');
    }

    public function showFaq() : View {
        $faq = $this->_faqModel->getFaq();

        return view('pubblica/faq')
                        ->with('faq',$faq);
    }
}
