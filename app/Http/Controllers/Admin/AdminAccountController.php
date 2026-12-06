<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Rules\LettersAndNumbers;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminAccountController extends Controller
{
    public function index(Request $request)
    {
        $accounts = User::where('role', 'admin')
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%")))
            ->orderBy('name')->paginate(10)->withQueryString();

        return view('admin.accounts.index', compact('accounts'));
    }

    public function create()
    {
        return view('admin.accounts.form', ['account' => new User]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());
        User::create($data + ['role' => 'admin']);

        return redirect()->route('admin.accounts.index')->with('success', 'Đã tạo tài khoản admin.');
    }

    public function edit(User $account)
    {
        abort_unless($account->isAdmin(), 404);

        return view('admin.accounts.form', compact('account'));
    }

    public function update(Request $request, User $account)
    {
        abort_unless($account->isAdmin(), 404);
        $data = $request->validate($this->rules($account), $this->messages());
        if (empty($data['password'])) {
            unset($data['password']); // để trống = giữ mật khẩu cũ
        }
        $account->update($data);

        return redirect()->route('admin.accounts.index')->with('success', 'Đã cập nhật tài khoản admin.');
    }

    public function destroy(User $account)
    {
        abort_unless($account->isAdmin(), 404);

        if ($account->id === auth()->id()) {
            return back()->withErrors(['account' => 'Bạn không thể xóa chính tài khoản đang đăng nhập.']);
        }
        $account->delete();

        return back()->with('success', 'Đã xóa tài khoản admin.');
    }

    private function rules(?User $account = null): array
    {
        return [
            'name' => 'required|string|max:100',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($account?->id)],
            'password' => [$account ? 'nullable' : 'required', 'string', 'min:8', 'confirmed', new LettersAndNumbers],
        ];
    }

    private function messages(): array
    {
        return [
            'name.required' => 'Vui lòng nhập họ tên.',
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không hợp lệ.',
            'email.unique' => 'Email này đã được sử dụng.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.min' => 'Mật khẩu tối thiểu 8 ký tự.',
            'password.confirmed' => 'Nhập lại mật khẩu chưa khớp.',
        ];
    }
}
