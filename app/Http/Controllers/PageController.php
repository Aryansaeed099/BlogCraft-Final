<?php
namespace App\Http\Controllers;
use App\Models\{Post,User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth,Hash};
class PageController {
 public function home(Request $r){
 $filters=$r->validate(['q'=>'nullable|string|max:100','category'=>'nullable|string|max:80']);
 $posts=Post::with('user')->when($filters['q']??null,fn($query,$q)=>$query->where(fn($sub)=>$sub->where('title','like','%'.$q.'%')->orWhere('content','like','%'.$q.'%')))->when($filters['category']??null,fn($query,$c)=>$query->where('category',$c))->latest()->paginate(12)->withQueryString();
 return view('pages.home',['posts'=>$posts,'categories'=>Post::distinct()->orderBy('category')->pluck('category')]); }
 public function show(Post $post){return view('pages.show',compact('post'));}
 public function register(Request $r){$data=$r->validate(['name'=>'required|string|max:100','email'=>'required|email|max:255|unique:users','password'=>'required|string|min:8|max:72|confirmed']);$data['password']=Hash::make($data['password']);Auth::login(User::create($data));$r->session()->regenerate();return redirect()->route('dashboard');}
 public function login(Request $r){$data=$r->validate(['email'=>'required|email','password'=>'required|string|max:72']);if(!Auth::attempt($data))return back()->withErrors(['email'=>'Invalid credentials.'])->onlyInput('email');$r->session()->regenerate();return redirect()->intended(route('dashboard'));}
 public function logout(Request $r){Auth::logout();$r->session()->invalidate();$r->session()->regenerateToken();return redirect()->route('home');}
 public function dashboard(Request $r){$base=$r->user()->posts();$stats=['total'=>(clone $base)->count(),'categories'=>(clone $base)->distinct()->count('category'),'month'=>(clone $base)->where('created_at','>=',now()->startOfMonth())->count()];$filters=$r->validate(['q'=>'nullable|string|max:100']);$posts=(clone $base)->when($filters['q']??null,fn($query,$q)=>$query->where('title','like','%'.$q.'%'))->latest()->paginate(10)->withQueryString();return view('pages.dashboard',compact('posts','stats'));}
 private function data(Request $r){return $r->validate(['title'=>'required|string|max:200','category'=>'required|string|max:80','content'=>'required|string|max:50000']);}
 private function owner(Request $r,Post $post){abort_unless((int)$r->user()->id===(int)$post->user_id,403);}
 public function create(){return view('pages.create',['post'=>new Post]);}
 public function store(Request $r){$post=$r->user()->posts()->create($this->data($r));return redirect()->route('blog.show',$post)->with('success','Story published.');}
 public function edit(Request $r,Post $post){$this->owner($r,$post);return view('pages.create',compact('post'));}
 public function update(Request $r,Post $post){$this->owner($r,$post);$post->update($this->data($r));return redirect()->route('blog.show',$post)->with('success','Story updated.');}
 public function destroy(Request $r,Post $post){$this->owner($r,$post);$post->delete();return redirect()->route('dashboard')->with('success','Story deleted.');}
}
