<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;

class AdminController extends Controller
{
    public function loginPage() { return view('admin.login'); }

    public function login(Request $request)
    {
        $admin = DB::table('admins')->where('email', $request->email)->first();
        if ($admin && Hash::check($request->password, $admin->password)) {
            session(['admin_id' => $admin->id, 'admin_name' => $admin->name]);
            return redirect()->route('admin.dashboard');
        }
        return back()->with('error', "Email yoki parol noto'g'ri!");
    }

    public function logout()
    {
        session()->flush();
        return redirect()->route('admin.login');
    }

    public function dashboard()
    {
        $stats = [
            'users'         => DB::table('bot_users')->count(),
            'messages'      => DB::table('bot_messages')->count(),
            'registrations' => DB::table('registrations')->count(),
            'new_reg'       => DB::table('registrations')->where('status', 'new')->count(),
            'courses'       => DB::table('courses')->count(),
        ];
        return view('admin.dashboard', compact('stats'));
    }

    public function users()
    {
        $users = DB::table('bot_users')->orderByDesc('created_at')->paginate(20);
        return view('admin.users', compact('users'));
    }

    public function messages()
    {
        $messages = DB::table('bot_messages')
            ->leftJoin('bot_users', 'bot_messages.telegram_id', '=', 'bot_users.telegram_id')
            ->select('bot_messages.*', 'bot_users.first_name', 'bot_users.username')
            ->orderByDesc('bot_messages.created_at')
            ->paginate(30);
        return view('admin.messages', compact('messages'));
    }

    public function courses()
    {
        $courses = DB::table('courses')->orderByDesc('created_at')->get();
        return view('admin.courses', compact('courses'));
    }

    public function storeCourse(Request $request)
    {
        DB::table('courses')->insert([
            'name'        => $request->name,
            'emoji'       => $request->emoji ?? '📚',
            'description' => $request->description,
            'duration'    => $request->duration,
            'price'       => $request->price,
            'is_active'   => true,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);
        return back()->with('success', "Kurs qo'shildi!");
    }

    public function deleteCourse($id)
    {
        DB::table('courses')->delete($id);
        return back()->with('success', "Kurs o'chirildi!");
    }

    public function schedules()
    {
        $schedules = DB::table('schedules')->get();
        return view('admin.schedules', compact('schedules'));
    }

    public function storeSchedule(Request $request)
    {
        DB::table('schedules')->insert([
            'time_slot'   => $request->time_slot,
            'description' => $request->description,
            'is_active'   => true,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);
        return back()->with('success', "Jadval qo'shildi!");
    }

    public function deleteSchedule($id)
    {
        DB::table('schedules')->delete($id);
        return back()->with('success', "Jadval o'chirildi!");
    }

    public function registrations()
    {
        $registrations = DB::table('registrations')->orderByDesc('created_at')->paginate(20);
        return view('admin.registrations', compact('registrations'));
    }

    public function updateRegistration(Request $request, $id)
    {
        DB::table('registrations')->where('id', $id)->update(['status' => $request->status]);
        return back()->with('success', 'Status yangilandi!');
    }

    // BROADCAST — hamma foydalanuvchilarga xabar
    public function broadcast(Request $request)
    {
        $token = env('TELEGRAM_BOT_TOKEN');
        $users = DB::table('bot_users')->pluck('telegram_id');
        $count = 0;

        foreach ($users as $chatId) {
            $response = Http::post("https://api.telegram.org/bot{$token}/sendMessage", [
                'chat_id'    => $chatId,
                'text'       => $request->message,
                'parse_mode' => 'Markdown',
            ]);
            if ($response->ok()) $count++;
            usleep(50000); // 0.05 soniya kutish (spam himoya)
        }

        return back()->with('success', "✅ Xabar {$count} ta foydalanuvchiga yuborildi!");
    }
}
