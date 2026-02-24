 ![カフェSUPPLEのkv写真です](/img/READMD-kv.png)

# カフェSUPPLE (架空サイト)

## 概要

Hello Mentor の課題でFigmaのデザインカンプをもとに、WordPress化しました。

## 制作期間

2025年12月~2026年1月(約2週間)

## 公開URL

[supple-cafe.kazunori-folio.com/](https://supple-cafe.kazunori-folio.com/)

## 概要

架空のカフェサイトです。  
WordPressを用いて、メニュー、店舗情報、ブログをクライアントが更新できるようにしました。  
店舗情報はキーワード、エリア検索が可能になっています。

## 開発環境のセットアップ

### 構築環境

- Cursor
- LocalWP
- WP環境：WordPress 6.9

## Cursor 推奨拡張機能

開発効率を向上させるために、以下の拡張機能の使用しています

### SCSS 開発

- **Live Sass Compiler**： SCSS ファイルのリアルタイムコンパイル

### コードフォーマット

- **Format HTML in PHP**： PHP ファイル内の HTML と PHP コードの自動フォーマット
- **Prettier**： SCSS、JavaScript、JSON 等のコードフォーマット

## ファイル構成

```
MORISITA Corporation theme/
├── css/
├── img/
├── js/
├── scss/
├── template/
├── favicon.ico
├── *.php
├── ogp.png
├── README.md
├── screenshot.png
├── style.css
└── webclip.png
```

### 重要な注意事項

- **テーマファイル以外**: データベース、プラグイン設定等は
  WPvivid で共有するため、管理者に連絡すること

## コーディングルール

- **命名規則**: FLOCSS (c-,l- プレフィックスを使用)
- **CSS**: Sass(SCSS) を使用
- **PHP**: セキュリティのため、エスケープ処理を行う
