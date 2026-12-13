<?php

namespace Modules\Localize\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\App;
use App\Exports\LanguageValueExport;
use App\Imports\LanguageValueImport;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Lang;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Session;
use Modules\Localize\Entities\Language;
use Illuminate\Support\Facades\Validator;
use Modules\Localize\Entities\Langstring;
use Modules\Localize\Entities\Langstrval;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Database\Eloquent\Collection;
use Stichoza\GoogleTranslate\GoogleTranslate;
use Modules\Localize\Http\DataTables\LanguageValueDataTable;

class LocalizeController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:read_language_list')->only(['languagelist', 'languageStringValueindex', 'languageStringList', 'exportAll']);
        $this->middleware('permission:update_language_list')->only(['lanstrvaluestore', 'importLanguageValues', 'languageValueSync']);
        $this->middleware('permission:create_language_list')->only(['languageStore', 'storelanstring']);
        $this->middleware('permission:delete_language_list')->only(['languageDestroy', 'languageStringDestroy']);
    }

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        return view('localize::index');
    }

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function languagelist()
    {

        // Session::put('applocale', 'en');
        $langList_DB  = DB::table('lang')->where('id', '<>', 1)->get();
        $languageList = Language::paginate(10);
        return view('localize::language_list', compact('langList_DB', 'languageList'));
    }

    public function languageStringValueindex(LanguageValueDataTable $datatables, $id)
    {
        $langName = Language::where('id', $id)->first();
        return $datatables->with('id', $id)->render('localize::langstrvalue', compact('langName'));
    }

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function lanstrvaluestore(Request $request)
    {
        $phraseValues  = $request->lanstrvalue;
        $phraseValueId = $request->lanstrvalueid;
        $localizeId    = $request->localizeid;
        $phraseId      = $request->langstringid;

        $arrayUpdate = [];

        foreach ($phraseValues as $key => $phraseValue) {
            $arrayUpdate[$key] = [
                "id"            => $phraseValueId[$key],
                "localize_id"   => $localizeId[$key],
                "phrase_value"  => $phraseValue,
                "langstring_id" => $phraseId[$key],
            ];
        }

        Langstrval::upsert(
            $arrayUpdate,
            ['id', 'localize_id', 'langstring_id'],
            ['phrase_value']
        );

        $languageId = $localizeId[0];

        $languageFileWritedContent = $this->writeLangFile($languageId);

        // The folder comes from the saved language, never from the request.
        $folder = Language::findOrFail($languageId)->value;
        abort_unless($this->isLangFolder($folder), 422);
        $writePath = lang_path($folder . "/language.php");
        File::put($writePath, $languageFileWritedContent);

        return redirect()->back();

    }

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function languageStringList()
    {
        $languageStringList = Langstring::latest()->paginate(10);
        return view('localize::language_string_list', compact('languageStringList'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('localize::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function languageStore(Request $request)
    {
        $request->validate([
            'langname' => 'unique:languages|required',
            // Used as a folder name under lang/
            'value'    => ['required', 'regex:/^[A-Za-z_-]+$/'],
        ]);

        //find the language
        $findLang = DB::table('lang')->where('value', $request->value)->first();



        $data = [
            'langname'      => $request->langname,
            'value'         => $request->value,
            'short_code'    => $findLang ? $findLang->short_code : null,
        ];

        $path = lang_path($request->value);



        if (File::isDirectory($path)) {
        } else {

            File::makeDirectory($path, 0777, true, true);
            $targetFileLocation = lang_path($request->value . '/language.php');
            $makeCopyFile       = lang_path('en/language.php');
            File::copy($makeCopyFile, $targetFileLocation);
        }

        $localize_value     = Language::create($data);
        $localize_id        = $localize_value->id;
        $languageStringList = Langstring::all();
        $currentTime        = Carbon::now();

        $arrayUpdate = [];

        foreach ($languageStringList as $key => $lanvalue) {
            $arrayUpdate[$key] = [
                "localize_id"   => $localize_id,
                "langstring_id" => $lanvalue->id,
                "created_at"    => $currentTime,
                "updated_at"    => $currentTime,
            ];
        }

        Langstrval::insert($arrayUpdate);

        return redirect()->back()->with('success', __('language.data_save'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function storelanstring(Request $request)
    {
        $request->validate([
            'key' => 'unique:langstrings|required',
        ]);

        $getdata = $request->key;

        $getdata = preg_replace('/[^A-Za-z0-9\-]/', ' ', $getdata);
        $getdata = preg_replace('/[\/\&%#\$]/', ' ', $getdata);
        $getdata = str_replace(' ', '_', $getdata);
        $getdata = strtolower($getdata);

        $data = [
            "key" => $getdata,
        ];

        $currentTime  = Carbon::now();
        $langstringid = Langstring::create($data);

        $languagelist = Language::all();

        $inserData = [];

        foreach ($languagelist as $key => $value) {
            $inserData[$key] = [
                "localize_id"   => $value->id,
                "langstring_id" => $langstringid->id,
                "created_at"    => $currentTime,
                "updated_at"    => $currentTime,
            ];
        }

        Langstrval::insert($inserData);
        return redirect()->back()->with('success', __('language.data_save'));
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('localize::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('localize::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function languageStringDestroy($id)
    {
        Langstring::where('id', $id)->delete();
        Toastr::success('Deleted Successfully..!!', 'Success');
        return response()->json(['success' => 'success']);
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function languageDestroy($id)
    {
        $lang = Language::findOrFail($id);
        abort_unless($this->isLangFolder($lang->value), 422);
        $this->forceDeleteDirectory(lang_path($lang->value));
        $lang->delete();
        Toastr::success('Deleted Successfully..!!', 'Success');
        return response()->json(['success' => 'success']);
    }

    private function forceDeleteDirectory($directory)
    {
        // Retrieve the list of files and directories
        $files = scandir($directory);

        foreach ($files as $file) {

            if ($file != '.' && $file != '..') {
                $filePath = $directory . '/' . $file;

                if (is_dir($filePath)) {
                    // Recursively delete subdirectories
                    $this->forceDeleteDirectory($filePath);
                } else {
                    // Delete files
                    unlink($filePath);
                }

            }

        }

        // Delete the empty directory
        rmdir($directory);
    }

    public function writeLangFile($languageId)
    {
        $langSubStrDetail = Langstrval::where('localize_id', $languageId)->get();

        $phrases = [];
        foreach ($langSubStrDetail as $langvalud) {
            $phrases[(string) $langvalud->langstring->key] = (string) $langvalud->phrase_value;
        }

        // var_export escapes every key and value, so a phrase can never become PHP code.
        return "<?php\nreturn " . var_export($phrases, true) . ";\n";
    }

    /** A language folder name: letters, "_" and "-" only, so it stays inside lang/. */
    private function isLangFolder(?string $folder): bool
    {
        return (bool) preg_match('/^[A-Za-z_-]+$/', (string) $folder);
    }

    public function switchLang($lang)
    {
        Session::put('applocale', $lang);
        Toastr::success('Language Save Successfully', 'Success');
        return redirect()->back();
    }

    public function exportAll($localize_id)
    {
        $export = Langstrval::where('localize_id', $localize_id)->with('langstring:id,key')->get(['id', 'langstring_id', 'phrase_value']);

        $collection = new Collection();

        foreach ($export as $ex) {
            $collection->push((object) [
                'id'            => $ex->id,
                'langstring_id' => $ex->langstring->key,
                'phrase_value'  => $ex->phrase_value,
            ]);
        }

        return Excel::download(new LanguageValueExport($collection), 'export.csv');
    }

    public function importLanguageValues(Request $request)
    {



            $validator = Validator::make($request->all(), [
                'language_phrase_value_import' => 'required|file|mimes:csv,txt,xlsx,xls',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => 'error', 'message' => __('language.language_phrase_import_required')]);
            }

            if ($request->hasFile('language_phrase_value_import')) {

                // $request->file('language_phrase_value_import')->getRealPath();
                Excel::import(new LanguageValueImport, $request->file('language_phrase_value_import'));
            }


                return redirect()->back()->with('success', __('language.language_phrase_import_success'));



    }
    public function translateLang(){
        require 'vendor/autoload.php';
        $current_active_lang=App::getLocale();
        $tr = new GoogleTranslate($current_active_lang); // Set target language to dynamic
        // Load your language file from the correct path
        $translations = include 'lang/en/language.php';

        $translatedArray = [];

        foreach ($translations as $key => $value) {
            try {
                $translatedArray[$key] = $tr->translate($value);
            } catch (\Exception $e) {
                // Handle the error (e.g., log it)
                $translatedArray[$key] = $value; // Fallback to the original text
                return false;
            }
        }

        // Save the translated array to a new file in the 'ar' directory
        file_put_contents('lang/'.$current_active_lang.'/language.php', '<?php return ' . var_export($translatedArray, true) . ';');
        return true;
    }
    public function languageValueSync($id)
    {
        
        $trans=$this->translateLang();
        if($trans==true){
            $key = 0;
            $lval = Langstrval::where('localize_id',$id);
            $lval->delete();
            $lang_strs = __('language');
            foreach($lang_strs as $i => $str) {
                $lang = new Langstrval();
                $lang->localize_id = $id;
                $lang->langstring_id = $key + 1;
                $lang->phrase_value = $str;
                $lang->save();

                $key++;
            }
            return redirect()->back()->with('success', __('language.language_phrase_import_success'));
        }else{
            return response()->json(['status' => 'error', 'message' =>'Translate Issue']);
        }
    }

}
