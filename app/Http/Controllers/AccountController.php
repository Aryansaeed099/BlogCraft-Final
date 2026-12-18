<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
class AccountController {
 public function show(Request $r){return view('pages.account',['user'=>$r->user()]);}
 public function update(Request $r){$u=$r->user();$data=$r->validate(['name'=>'required|string|max:100','email'=>['required','email','max:255',Rule::unique('users')->ignore($u->id)],'current_password'=>'required|current_password']);unset($data['current_password']);$u->update($data);return back()->with('success','Profile updated.');}
 public function password(Request $r){$data=$r->validate(['current_password'=>'required|current_password','password'=>'required|string|min:8|max:72|confirmed|different:current_password']);$u=$r->user();$u->password=Hash::make($data['password']);$u->api_token_hash=null;$u->save();$r->session()->regenerate();return back()->with('success','Password changed. API token revoked.');}
}
