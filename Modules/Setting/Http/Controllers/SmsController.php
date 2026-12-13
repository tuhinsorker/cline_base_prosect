<?php

namespace Modules\Setting\Http\Controllers;

use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Modules\Setting\Entities\SmsConfig;
use Modules\Setting\Http\Requests\SmsRequest;

class SmsController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:read_mail_setup')->only('index');
        $this->middleware('permission:create_mail_setup')->only('store');
    }

    public function index()
    {
        return view('setting::sms.index', [
            'sms' => SmsConfig::first(),
        ]);
    }

    public function store(SmsRequest $request)
    {
        $sms = $request->id ? SmsConfig::findOrFail($request->id) : new SmsConfig();

        $sms->fill($request->validated());
        $sms->is_active = $request->boolean('is_active');
        $sms->save();

        Toastr::success('SMS config saved successfully :)', 'Success');
        return redirect()->route('sms.index')->with('success', 'SMS config updated successfully');
    }
}
