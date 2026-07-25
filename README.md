# testing-app-practice

## 概要

COACHTECH 教材 Tutorial 10-5「テスト ハンズオン演習」で作成した成果物です。
Laravelのテスト機能を使って、ユーザー作成機能のテストコードを作成した。

## 使用技術

- PHP 8.x
- Laravel 10.x
- PHPUnit（テスト）
- Eloquent / Factory

## 学んだこと

- データベースを使うテストでは必ず、`use RefreshDatabase;`を使用してDBのリセットをする。
- データベースに保存ができているか（存在するか）のテスト
    ```php
      $this->assertDatabaseHas('テーブル名',['カラム名' => '値',...]);
    ```
- テスト内で指定した例外がスローされることを期待する
    ```php
      $this->expectException(例外クラス::class);
    ```
    例外が発生する処理の前に呼び出す

## 動作確認

`sail artisan test --filter UserTest` を実行
<img src="C:\Users\maeyf\OneDrive\画像\スクリーンショット\スクリーンショット 2026-07-25 211635.png" alt="スクリーンショット">
