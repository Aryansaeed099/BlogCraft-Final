<?php
namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
class ApiController {
 private function token(User $user){$token=Str::random(80);$user->api_token_hash=hash('sha256',$token);$user->save();return response()->json(['user'=>$user,'token'=>$token]);}
 public function register(Request $r){$data=$r->validate(['name'=>'required|string|max:100','email'=>'required|email|max:255|unique:users','password'=>'required|string|min:8|max:72|confirmed']);$data['password']=Hash::make($data['password']);return $this->token(User::create($data))->setStatusCode(201);}
 public function login(Request $r){$data=$r->validate(['email'=>'required|email','password'=>'required|string|max:72']);$user=User::where('email',$data['email'])->first();if(!$user||!Hash::check($data['password'],$user->password))return response()->json(['message'=>'Invalid credentials'],401);return $this->token($user);}
 private function user(Request $r): User {$token=$r->bearerToken();$user=$token?User::where('api_token_hash',hash('sha256',$token))->first():null;abort_unless($user,401,'Unauthenticated');return $user;}
 public function logout(Request $r){$u=$this->user($r);$u->api_token_hash=null;$u->save();return response()->noContent();}
 public function index(){return response()->json(Post::with('user:id,name')->latest()->paginate(10));}
 public function show(Post $post){return response()->json($post->load('user:id,name'));}
 private function data(Request $r){return $r->validate(['title'=>'required|string|max:200','category'=>'required|string|max:80','content'=>'required|string|max:50000']);}
 public function store(Request $r){$u=$this->user($r);return response()->json(Post::create($this->data($r)+['user_id'=>$u->id]),201);}
 public function update(Request $r,Post $post){abort_unless((int)$this->user($r)->id===(int)$post->user_id,403);$post->update($this->data($r));return response()->json($post);}
 public function destroy(Request $r,Post $post){abort_unless((int)$this->user($r)->id===(int)$post->user_id,403);$post->delete();return response()->noContent();}
}
