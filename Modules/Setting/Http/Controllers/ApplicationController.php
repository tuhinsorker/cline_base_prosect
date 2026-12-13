<?php
namespace Modules\Setting\Http\Controllers;

use DateTime;
use DateTimeZone;
use App\Scopes\Asc;
use App\Http\Controllers\Controller;
use Intervention\Image\Facades\Image;
use Modules\Setting\Entities\Country;
use Modules\Setting\Entities\Currency;
use Modules\Setting\Entities\Language;
use Illuminate\Support\Facades\Storage;
use Modules\Setting\Entities\Application;
use Modules\Setting\Http\Requests\ApplicationRequest;

class ApplicationController extends Controller {

    public function __construct()
    {
        $this->middleware('permission:read_application')->only('application');
        $this->middleware('permission:update_application')->only(['edit', 'update']);

    }

    public function application() {

        $app        = Application::first();
        $currencies = Currency::withoutGlobalScopes([Asc::class])->whereStatus(1)->get();
        $langs      = Language::withoutGlobalScopes([Asc::class])->get();
        $country    = Country::getCacheInfo();

        // Create an array of all timezones
        $timezoneIdentifiers = timezone_identifiers_list();
        // Initialize an empty array to store timezone options
        $timezones = [];
        // Loop through each timezone identifier and add it to the array
        foreach ($timezoneIdentifiers as $timezoneIdentifier) {
            $timezone = new DateTimeZone($timezoneIdentifier);
            // Use the 'getName' method to get the timezone identifier
            $timezoneName = $timezone->getName();
            // Use the DateTime class to format the timezone abbreviation
            $dateTime = new DateTime('now', $timezone);
            $timezoneAbbreviation = $dateTime->format('T');
            // Store the timezone identifier, formatted name, and abbreviation in the array
            $timezones[$timezoneIdentifier] = [
                'name' => $timezoneName,
                'abbreviation' => $timezoneAbbreviation,
            ];
        }
        // You can also sort the timezones alphabetically
        asort($timezones);


        return view('setting::application', [
            'currencies' => $currencies,
            'app'        => $app,
            'langs'      => $langs,
            'timezones'      => $timezones,
            'country'    => $country,
        ]);
    }



    public function update(ApplicationRequest $request, $id) {

        $app = Application::findOrFail($id);

        $old = $app->logo;
        $old_sidebar_logo = $app->sidebar_logo;
        $old_sidebar_collapsed_logo = $app->sidebar_collapsed_logo;
        $old_login_image = $app->old_login_image;
        $oldFavicon = $app->favicon;
        $app->fill($request->except(['logo', 'favicon', 'fixed_date', 'sidebar_logo']));

        if ($request->hasFile('logo')) {
            if ($old) {
                $this->deleteFile($old);
            }
            $request_file         = $request->file('logo');
            $name  = time() . 'logo.' . uploadExtension($request_file);
            $path  = Storage::disk('public')->putFileAs('application', $request_file, $name);
            Image::make($request_file)->resize(145, 50)->save(public_path('storage/'.$path));
            $app->logo = $path;
        }

        if ($request->hasFile('sidebar_logo')) {
            if ($old_sidebar_logo) {
                $this->deleteFile($old_sidebar_logo);
            }

            $request_file         = $request->file('sidebar_logo');
            $name  = time() . 'sidebar-logo.' . uploadExtension($request_file);
            $path  = Storage::disk('public')->putFileAs('application', $request_file, $name);
            Image::make($request_file)->resize(250, 80)->save(public_path('storage/'.$path));
            $app->sidebar_logo = $path;

        }

        if ($request->hasFile('sidebar_collapsed_logo')) {
            if ($old_sidebar_collapsed_logo) {
                $this->deleteFile($old_sidebar_collapsed_logo);
            }
            $request_file         = $request->file('sidebar_collapsed_logo');
            $name  = time() . 'sidebar-collapsed-logo.' . uploadExtension($request_file);
            $path  = Storage::disk('public')->putFileAs('application', $request_file, $name);
            Image::make($request_file)->resize(37, 37)->save(public_path('storage/'.$path));
            $app->sidebar_collapsed_logo = $path;

        }

        if ($request->hasFile('login_image')) {
            if ($old_login_image) {
                $this->deleteFile($old_login_image);
            }
            $request_file = $request->file('login_image');
            $name     = time() . rand(10, 1000) . '.' . uploadExtension($request_file);
            $path         = $request_file->storeAs('application', $name, 'public');
            $app->login_image = $path;
        }

        if ($request->hasFile('favicon')) {
            if ($oldFavicon) {
                $this->deleteFile($oldFavicon);
            }
            $request_file         = $request->file('favicon');
            $name  = time() . 'favicon.' . uploadExtension($request_file, ['ico', 'png', 'jpg', 'jpeg', 'gif', 'webp']);
            $path  = Storage::disk('public')->putFileAs('application', $request_file, $name);
            Image::make($request_file)->resize(60, 60)->save(public_path('storage/'.$path));
            $app->favicon = $path;
        }

        $app->update();
        cache()->forget('appSetting');
        return redirect()->back()->with('success', __('language.application_updated'));

    }

    /** Removes an earlier upload from the public disk (paths are stored relative to it). */
    private function deleteFile(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
