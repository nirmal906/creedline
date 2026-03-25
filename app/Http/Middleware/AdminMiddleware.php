<?php
    namespace App\Http\Middleware;
    use Closure;
    class AdminMiddleware{
        public function handle($request, Closure $next){
            if(!session()->has('admin_logged_in')){
                return redirect()->route('admin.dashboard');
            }
            $role = session('role');
            if($role == 2){
                $allowedRoutes = [
                    'admin.products',
                    'get.subcategory',
                    'admin.products.table',
                    'admin.products.save',
                    'admin.products.edit',
                    'admin.products.delete',
                    'admin.logout',
                ];
                $currentRoute = $request->route()->getName();
                if(!in_array($currentRoute, $allowedRoutes)){
                    return redirect()->route('admin.products')->with('error', 'Access denied for this section.');
                }
            }
            return $next($request);
        }
    }
?>