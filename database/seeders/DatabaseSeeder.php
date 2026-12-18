<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
class DatabaseSeeder extends Seeder {
 public function run(): void {
  if (!app()->environment('local','testing')) { throw new \RuntimeException('Demo seed is local only.'); }
  $user=User::firstOrCreate(['email'=>'demo@example.test'],['name'=>'BlogCraft Demo','password'=>Hash::make(Str::random(48))]);
  foreach (['Laravel'=>'Getting started with Laravel','Database'=>'Understanding MySQL relationships','Frontend'=>'Responsive Bootstrap layouts'] as $category=>$title) {
   $user->posts()->firstOrCreate(['title'=>$title],['category'=>$category,'content'=>'Sample educational article for the BlogCraft database integration module.']);
  }
 }
}
