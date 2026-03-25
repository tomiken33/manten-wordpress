# 満天の星 WordPress カスタマイズ

**サイト**: https://manten.chimera-graphiqs.com/
**テーマ**: SWELL + swell_child（子テーマ）

---

## ディレクトリ構成

```
manten-wordpress/
├── theme/
│   └── swell_child/
│       ├── style.css       # 子テーマ定義
│       └── functions.php   # 子テーマ関数
├── database/
│   ├── additional-css.css      # カスタマイザー追加CSS（復元時はWordPress管理 > カスタマイズ > 追加CSSに貼り付け）
│   └── page-14-top-blocks.html # トップページ(ID:14)ブロック内容（復元時はコードエディターに貼り付け）
└── README.md
```

---

## 復元手順

### 1. テーマファイル
- `theme/swell_child/` を `/wp-content/themes/swell_child/` にアップロード（FTP/SFTP）
- WordPress管理 > 外観 > テーマ で「SWELL CHILD」を有効化

### 2. 追加CSS
- WordPress管理 > 外観 > カスタマイズ > 追加CSS
- `database/additional-css.css` の内容を貼り付けて保存

### 3. トップページブロック
- WordPress管理 > 固定ページ > トップページ > 編集
- 右上メニュー > コードエディター
- `database/page-14-top-blocks.html` の内容を貼り付けて保存

### 4. MetaSlider設定（要手動）
- スライダーID: 69
- 設定: carouselMode=true, minItems=2, width=960, height=520, delay=5000

### 5. カテゴリー（要確認）
- さみしい夜の句会報 (ID:4, slug:haiku-report)
- イベント (ID:5, slug:event)
- そのほか (ID:6, slug:other)
