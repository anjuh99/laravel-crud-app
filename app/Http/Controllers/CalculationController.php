<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Calculation;

class CalculationController extends Controller
{
    // මේ Function එකෙන් තමයි මුල් පිටුව පෙන්නන්නේ
    public function index(){
        // 1. දත්ත ඔක්කොම ගන්න (අන්තිමට දාපු එක උඩට එන විදියට)
        // Calculation::all() දැම්මොත් ඔක්කොම එනවා. 
        // orderBy('id', 'desc')->get() දැම්මොත් අලුත් ඒවා උඩට එනවා.
        $calculations = Calculation::orderBy('id', 'desc')->get();

        // 2. දැන් මේ දත්ත ටික view එකට පාර්සල් කරලා යවන්න ඕන
        // compact('calculations') කියන්නේ හරියට ['calculations' => $calculations] වගේ වැඩක්
        return view('home', compact('calculations'));
    }

    // --- අලුත් Function එක (Store) ---
    // Request $request කියන්නේ Form එකෙන් එවන දත්ත මල්ල
    public function store(Request $request) {
        
        // 1. අලුත් Record එකක් හදමු
        // Calculation කියන්නේ අපේ Model එක
        Calculation::create([
            'length' => $request->length, // Form එකේ length එක DB එකේ length එකට
            'width'  => $request->width,
            'area'   => $request->area
        ]);

        // 2. වැඩේ ඉවර වෙලා ආපහු මුල් පිටුවටම යවමු (Success message එකක් එක්ක)
        return redirect('/')->with('success', 'Data Saved Successfully via Laravel! 🚀');
    }

    // $id එක පාරෙන්ම (Route එකෙන්) අපිට ලැබෙනවා

    public function destroy($id){
    
        // 1. අදාල ID එක තියෙන පේළිය හොයාගන්න (Find)
        $data = Calculation::find($id);

        // 2. ඒක මකලා දාන්න (Delete)
        $data->delete();

        // 3. ආපහු මුල් පිටුවට යන්න (Message එකක් එක්ක)
        return redirect('/')->with('success', 'Record Deleted Successfully!');
    }

    public function edit($id){
        // 1. අදාල ID එක හොයාගන්න
        $data = Calculation::find($id);

        // 2. edit.blade.php පිටුවට ඒ දත්ත ටික යවන්න
        return view('edit', compact('data'));
    }

    // Update Function එක
    public function update(Request $request, $id){
        
        // 1. අදාල Record එක හොයාගන්න
        $data = Calculation::find($id);

        // 2. ඒක Update කරන්න (Form එකෙන් ආපු අලුත් දත්ත වලින්)
        $data->update([
            'length' => $request->length,
            'width'  => $request->width,
            'area'   => $request->area
        ]);

        // 3. වැඩේ ඉවර වුනාම Home Page එකට යවන්න (Message එකක් එක්ක)
        return redirect('/')->with('success', 'Data Updated Successfully! ✅');
    }
}
