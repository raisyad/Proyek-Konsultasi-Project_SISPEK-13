<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menfess;

class MenfessFormController extends Controller {
    public function index() {
        return view('users.menfess.form_menfess', [
            'title' => 'Form Menfess',
        ]);
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'from' => ['required', 'string', 'max:255'],
            'to' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:255'],
        ]);

        $validated['submit_at'] = now();

        Menfess::create($validated);

        return redirect('form_menfess')->with(['success' => 'Data Berhasil Disimpan!']);
    }
}
