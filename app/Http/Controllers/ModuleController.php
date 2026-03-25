<?php
    namespace App\Http\Controllers;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Schema;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Artisan;
    use Illuminate\Support\Facades\File;
    use Illuminate\Support\Str;
    use App\Models\Module;
    class ModuleController extends Controller{
        public function index(){
            $modules = Module::all();
            return view('modules.index', compact('modules'));
        }

        public function create(){
            return view('modules.create');
        }

        public function store(Request $request){
            $validated = $request->validate([
                'name'           => 'required|string|max:255|regex:/^[A-Za-z]+$/', // Only allows letters (no spaces, numbers, or special characters)
                'route_name'     => 'required|string|max:255|regex:/^[A-Za-z]+$/', // Only allows letters (no spaces, numbers, or special characters)
                'table_name'     => 'required|string|max:255|unique:modules,table_name|regex:/^[A-Za-z]+$/', // Only allows letters (no spaces, numbers, or special characters)
                'module_for'     => 'required|in:1,2',
                'fields'         => 'required|array|min:1',
                'fields.*.name'  => 'required|string|max:255|regex:/^[A-Za-z]+$/', // Only allows letters (no spaces, numbers, or special characters)
                'fields.*.type'  => 'required|string|in:string,text,integer,boolean,date,datetime,decimal',
                'svg'            => 'required'
            ]);
            $module = Module::create([
                'name'        => $validated['name'],
                'table_name'  => $validated['table_name'],
                'module_for'  => $validated['module_for'],
                'fields'      => $validated['fields'],
                'route_name'  => $validated['route_name'],
                'svg'         => $validated['svg'],
            ]);
            //  Generate the routes
            $routeName        = $request->route_name;  // Example route name
            $for              = $request->module_for;  // 1 means the route will include 'admin/'
            // Call the function to generate the routes
            $routeDefinitions = $this->generateCategoryRoutes($routeName, $for);

            // Now you can append the routes to routes/web.php
            $webRoutesPath = base_path('routes/web.php');
            file_put_contents($webRoutesPath, $routeDefinitions, FILE_APPEND);


            $tableName = $validated['table_name'];
            $fields    = $validated['fields'];

            // Create Table
            Schema::create($tableName, function (Blueprint $table) use ($fields) {
                $table->id();

                // Loop through the fields and create the respective columns dynamically
                foreach ($fields as $field) {
                    $name = $field['name'];
                    $type = $field['type'];

                    if ($type === 'decimal') {
                        $table->decimal($name, 10, 2)->nullable();
                    } else {
                        $table->{$type}($name)->nullable();
                    }
                }

                // Add the status, timestamps, and softDeletes
                $table->integer('status')->default(1);
                $table->timestamps(); // created_at, updated_at

                // Soft delete columns
                $table->softDeletes();

                // Add created_by, updated_by, deleted_by fields
                $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
                $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
                $table->foreignId('deleted_by')->nullable()->constrained('users')->onDelete('set null');
            });

            // Create Model
            $modelName = Str::studly(Str::singular($tableName));
            Artisan::call('make:model', ['name' => $modelName]);

            // Create Controller
            $controllerName = Str::studly($tableName) . 'Controller';
            $controllerPath = app_path("Http/Controllers/{$controllerName}.php");

            $imageField = collect($fields)->firstWhere('type', 'string');
            $imageColumnName = $imageField['name'] ?? 'image';

            $fieldValidationRules = implode("\n", array_map(function ($field) {
                $rule = 'nullable|string|max:255';
                if ($field['type'] === 'integer') $rule = 'nullable|integer';
                if ($field['type'] === 'boolean') $rule = 'nullable|boolean';
                return "            '{$field['name']}' => '{$rule}',";
            }, $fields));


            $indexUrl           = $request->module_for == 1 ? 'admin/' : '';

            $controllerTemplate = "<?php
                    namespace App\Http\Controllers;
                    use Illuminate\Http\Request;
                    use Illuminate\Support\Facades\DB;
                    use Yajra\DataTables\DataTables;
                    use Illuminate\Support\Facades\File;
                    class {$controllerName} extends Controller{
                        public function index(Request \$request){
                            return view('{$indexUrl}{$tableName}.{$tableName}');
                        }

                        public function datatable(Request \$request){
                            if(\$request->ajax()){
                                \$data = DB::table('{$tableName}')
                                    ->where('status', 1)
                                    ->orderBy('id', 'desc');
                                return DataTables::of(\$data)
                                    ->addIndexColumn()
                                    ->editColumn('{$imageColumnName}', function (\$row) {
                                        if (\$row->{$imageColumnName}) {
                                            return '<img src=\"' . asset('images/{$tableName}/' . \$row->{$imageColumnName}) . '\" class=\"w-10 h-10 rounded-full object-cover\" />';
                                        }
                                        return null;
                                    })
                                    ->addColumn('action', function (\$row) {
                                        return '
                                            <button onclick=\"editItem(' . \$row->id . ')\" class=\"text-blue-600\">Edit</button>
                                            <button onclick=\"deleteItem(' . \$row->id . ')\" class=\"text-red-600\">Delete</button>
                                        ';
                                    })
                                    ->rawColumns(['{$imageColumnName}', 'action'])
                                    ->make(true);
                            }
                            abort(403, 'Unauthorized');
                        }

                        public function save(Request \$request){
                            \$validated = \$request->validate([
                                'id' => 'nullable|integer|exists:{$tableName},id',
                                {$fieldValidationRules}
                                '{$imageColumnName}' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                            ]);
                            \$imagePath = null;
                            if (\$request->hasFile('{$imageColumnName}')) {
                                \$file = \$request->file('{$imageColumnName}');
                                \$filename = uniqid() . '.' . \$file->getClientOriginalExtension();
                                \$destination = public_path('images/{$tableName}');
                                if (!File::exists(\$destination)) {
                                    File::makeDirectory(\$destination, 0775, true);
                                }
                                \$file->move(\$destination, \$filename);
                                \$imagePath = \$filename;
                            }

                            if (!empty(\$validated['id'])) {
                                \$updateData = array_filter(\$validated);
                                if (\$imagePath) {
                                    \$updateData['{$imageColumnName}'] = \$imagePath;
                                }
                                \$updateData['updated_at'] = now();
                                DB::table('{$tableName}')->where('id', \$validated['id'])->update(\$updateData);
                                return response()->json(['success' => 'Updated successfully']);
                            } else {
                                \$insertData = array_filter(\$validated);
                                \$insertData['{$imageColumnName}'] = \$imagePath;
                                \$insertData['created_at'] = now();
                                \$insertData['updated_at'] = now();
                                DB::table('{$tableName}')->insert(\$insertData);
                                return response()->json(['success' => 'Saved successfully']);
                            }
                        }

                        public function edit(Request \$request)
                        {
                            \$item = DB::table('{$tableName}')->find(\$request->id);
                            if (!\$item) {
                                return response()->json(['error' => 'Not found'], 404);
                            }
                            return response()->json(['success' => true, 'data' => \$item]);
                        }

                        public function delete(Request \$request)
                        {
                            DB::table('{$tableName}')->where('id', \$request->id)->update([
                                'status' => 0,
                                'deleted_at' => now(),
                            ]);
                            return response()->json(['success' => 'Deleted successfully']);
                        }
                    }
                ";

            File::put($controllerPath, $controllerTemplate);

            // Create View
            if($request->module_for == 1){
                $viewPath = resource_path("views/admin/{$tableName}");
                $layout   = 'admin.layouts.app';
            } else {
                $viewPath = resource_path("views/{$tableName}");
                $layout   = 'layouts.app';
            }

            if (!File::exists($viewPath)) {
                File::makeDirectory($viewPath, 0775, true);
            }
            $indexViewPath       = $viewPath . '/' . $tableName . '.blade.php';
            $indexViewTemplate   = "@extends('{$layout}')
                @section('content')
                @endsection
            ";
            File::put($indexViewPath, $indexViewTemplate);
            return response()->json(['success' => true, 'message' => 'Module, table, model, and controller created.']);
        }


        private function generateCategoryRoutes( $routeName, $for)
        {
            $controller = $routeName.'Controller';
            // Prepare the route slug (remove 'admin.' prefix)
            $routeSlug  = str_replace('admin.', '', $routeName);

            // Determine the prefix based on $for parameter
            $routePrefix     = ($for == 1) ? 'admin/' : '';
            $routeNamePrefix = ($for == 1) ? 'admin.' : '';
            // Return the dynamically generated route definitions
            return "
                # {$routeName} Routes
                use App\\Http\\Controllers\\{$controller};
                Route::get('/{$routePrefix}{$routeSlug}', [{$controller}::class, 'index'])->name('{$routeNamePrefix}{$routeName}');
                Route::post('/{$routePrefix}{$routeSlug}/table', [{$controller}::class, 'datatable'])->name('{$routeNamePrefix}{$routeName}.table');
                Route::post('/{$routePrefix}{$routeSlug}/save', [{$controller}::class, 'save'])->name('{$routeNamePrefix}{$routeName}.save');
                Route::post('/{$routePrefix}{$routeSlug}/edit', [{$controller}::class, 'edit'])->name('{$routeNamePrefix}{$routeName}.edit');
                Route::post('/{$routePrefix}{$routeSlug}/delete', [{$controller}::class, 'delete'])->name('{$routeNamePrefix}{$routeName}.delete');";
        }
    }
?>