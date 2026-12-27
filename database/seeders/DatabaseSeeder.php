<?php
namespace Database\Seeders;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder {
    public function run(): void {
        if (!app()->environment(['local', 'testing'])) {
            throw new \RuntimeException('Fictional seed accounts are restricted to local/testing.');
        }
        $manager = User::firstOrCreate(['email'=>'manager@example.test'], ['name'=>'Demo Manager','role'=>'manager','password'=>Hash::make('LocalDemoOnly!2026')]);
        $agent = User::firstOrCreate(['email'=>'agent@example.test'], ['name'=>'Demo Agent','role'=>'agent','password'=>Hash::make('LocalDemoOnly!2026')]);
        $other = User::firstOrCreate(['email'=>'agent2@example.test'], ['name'=>'Demo Agent 2','role'=>'agent','password'=>Hash::make('LocalDemoOnly!2026')]);
        $rows = [
            ['Morgan Lee','northwind','Northwind Studio','website','new',$agent],
            ['Avery James','clearpath','Clearpath Works','referral','qualified',$agent],
            ['Taylor Quinn','cedar','Cedar Creek Labs','campaign','contacted',$other],
            ['Jordan Kim','bright','Brightview Services','website','won',$other],
            ['Casey Reed','orbit','Orbit Workshop','referral','new',$agent],
        ];
        foreach ($rows as [$name,$slug,$company,$source,$status,$assignee]) {
            $lead = Lead::firstOrCreate(['email'=>"$slug@example.test"], compact('name','company','source','status')+['assigned_to'=>$assignee->id]);
            if ($lead->wasRecentlyCreated) $lead->activities()->create(['user_id'=>$manager->id,'type'=>'created','message'=>'Fictional enquiry recorded.']);
        }
    }
}
