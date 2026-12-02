<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class UserTest extends TestCase
{
    //テストごとにデータベースをリセットする設定
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $user = User::factory()->create([
            'name' => 'テストユーザー',
            'email' => 'test@example.com',
        ]);
        $this->assertDatabaseHas('users', [
            'name' => 'テストユーザー',
            'email' => 'test@example.com',
        ]);
    }
    //メールアドレス重複テスト
    public function test_email_must_be_unique(): void
    {
        //一人目のユーザーを作成
        $user = User::factory()->create([
            'name' => 'テストユーザー',
            'email' => 'test@example.com',
        ]);

        //データベース例外が発生することを期待する
        $this->expectException(QueryException::class);

        //同じメールアドレスで二人めのユーザーを作成しようとする
        User::factory()->create([
            'name' => '別のユーザー',
            'email' => 'test@example.com',
        ]);
    }
}
