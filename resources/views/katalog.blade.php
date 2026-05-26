<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Premium | Material Bangunan</title>
    @vite(['resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-color: #0f172a;
            --card-bg: rgba(30, 41, 59, 0.7);
            --card-border: rgba(255, 255, 255, 0.1);
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --accent: #3b82f6;
            --accent-hover: #2563eb;
            --success: #5bf6c2ff;
            --danger: #f70000ff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-color);
            background-image: 
                radial-gradient(at 0% 0%, rgba(59, 130, 246, 0.15) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(139, 92, 246, 0.15) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(16, 185, 129, 0.1) 0px, transparent 50%);
            background-attachment: fixed;
            color: var(--text-main);
            min-height: 100vh;
            line-height: 1.6;
        }

        /* Container */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 4rem 2rem;
        }

        /* Header */
        .header {
            text-align: center;
            margin-bottom: 4rem;
            animation: fadeInDown 0.8s ease-out;
        }

        .header h1 {
            font-family: 'Outfit', sans-serif;
            font-size: 3.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #ffffff 0%, #94a3b8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1rem;
            letter-spacing: -1px;
        }

        .header p {
            color: var(--text-muted);
            font-size: 1.125rem;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Grid */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 2rem;
            animation: fadeInUp 0.8s ease-out;
        }

        /* Card */
        .card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 20px;
            padding: 1.75rem;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 280px;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; height: 4px;
            background: linear-gradient(90deg, #3b82f6, #8b5cf6);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            border-color: rgba(255, 255, 255, 0.2);
        }

        .card:hover::before {
            opacity: 1;
        }

        /* Category Badge */
        .category-badge {
            display: inline-block;
            padding: 0.35rem 0.8rem;
            background: rgba(59, 130, 246, 0.1);
            color: #60a5fa;
            border: 1px solid rgba(59, 130, 246, 0.2);
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 1.25rem;
            transition: all 0.3s ease;
        }

        .card:hover .category-badge {
            background: rgba(59, 130, 246, 0.2);
        }

        /* Product Title */
        .product-title {
            font-family: 'Outfit', sans-serif;
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: #fff;
            line-height: 1.3;
        }

        /* Product Details */
        .product-details {
            font-size: 0.875rem;
            color: var(--text-muted);
            margin-bottom: 2rem;
            flex-grow: 1;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.75rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .stock-good {
            color: var(--success);
            font-weight: 600;
            text-shadow: 0 0 10px rgba(16, 185, 129, 0.3);
        }

        .stock-low {
            color: var(--danger);
            font-weight: 600;
            text-shadow: 0 0 10px rgba(239, 68, 68, 0.3);
        }

        /* Footer / Price / Action */
        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto;
        }

        .price-wrapper {
            display: flex;
            flex-direction: column;
        }

        .price-label {
            font-size: 0.75rem;
            color: var(--text-muted);
            margin-bottom: 0.2rem;
        }

        .price {
            font-family: 'Outfit', sans-serif;
            font-size: 1.75rem;
            font-weight: 800;
            color: #fff;
        }
        
        .price span {
            font-size: 1rem;
            color: var(--text-muted);
            font-weight: 400;
            margin-right: 2px;
        }

        .btn-buy {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
            border: none;
            padding: 0.75rem 1.75rem;
            border-radius: 12px;
            font-family: 'Inter', sans-serif;
            font-weight: 600;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
        }

        .btn-buy:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.5);
            background: linear-gradient(135deg, #60a5fa, #3b82f6);
        }

        .btn-buy:active {
            transform: translateY(1px);
        }

        /* Animations */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header h1 {
                font-size: 2.5rem;
            }
            .container {
                padding: 2rem 1rem;
            }
            .card {
                padding: 1.25rem;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <header class="header">
            <h1>Katalog Material</h1>
            <p>Penuhi kebutuhan konstruksi dan renovasi anda kepada kami! Solusi pekerjaan anda!</p>
        </header>

        <div class="product-grid">
            @foreach($produk as $item)
                <div class="card">
                    <div>
                        <div class="category-badge">
                            {{ $item->kategori }}
                        </div>
                        
                        <h3 class="product-title">{{ $item->nama_barang }}</h3>

                        <div class="product-details">
                            <div class="detail-row">
                                <span>Kode SKU</span>
                                <span style="color: #cbd5e1; font-family: monospace;">{{ $item->kode_barang }}</span>
                            </div>
                            <div class="detail-row">
                                <span>Ketersediaan</span>
                                <span class="{{ $item->stok_tersedia < 50 ? 'stock-low' : 'stock-good' }}">
                                    {{ $item->stok_tersedia }} {{ $item->satuan }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <div class="price-wrapper">
                            <span class="price-label">Harga per {{ $item->satuan }}</span>
                            <div class="price">
                                <span>Rp</span>{{ number_format($item->harga_satuan, 0, ',', '.') }}
                            </div>
                        </div>
                        <button class="btn-buy">
                            Beli
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</body>
</html>
