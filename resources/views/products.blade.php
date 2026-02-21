<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anime List - Midterm Exam</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 10px;
            font-size: 2.5em;
        }
        
        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
            font-style: italic;
        }
        
        .anime-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }
        
        .anime-card {
            background: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            border-left: 5px solid #764ba2;
        }
        
        .anime-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }
        
        .anime-title {
            font-size: 1.5em;
            color: #333;
            margin-bottom: 10px;
            font-weight: bold;
        }
        
        .anime-details {
            margin: 15px 0;
        }
        
        .detail-item {
            margin: 8px 0;
            display: flex;
            align-items: center;
        }
        
        .detail-label {
            font-weight: bold;
            width: 90px;
            color: #555;
        }
        
        .detail-value {
            color: #333;
        }
        
        .genre {
            background: #e1e1e1;
            padding: 4px 10px;
            border-radius: 15px;
            font-size: 0.85em;
            display: inline-block;
            margin: 5px 0;
        }
        
        .rating {
            display: inline-block;
            background: #764ba2;
            color: white;
            padding: 4px 10px;
            border-radius: 15px;
            font-weight: bold;
        }
        
        .description {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #eee;
            color: #666;
            line-height: 1.5;
        }
        
        .year-badge {
            background: #667eea;
            color: white;
            padding: 3px 8px;
            border-radius: 5px;
            font-size: 0.8em;
            margin-left: 10px;
        }
        
        .stats {
            margin-top: 30px;
            text-align: center;
            padding: 20px;
            background: #f8f8f8;
            border-radius: 10px;
        }
        
        .stats p {
            margin: 5px 0;
            color: #666;
        }
        
        .stats .highlight {
            font-weight: bold;
            color: #764ba2;
            font-size: 1.2em;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            
            h1 {
                font-size: 2em;
            }
            
            .anime-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🎌 Anime Collection 🎌</h1>
        <p class="subtitle">My Favorite Anime Series</p>
        
        <div class="anime-grid">
            @foreach($animes as $anime)
            <div class="anime-card">
                <div class="anime-title">
                    {{ $anime['title'] }}
                    <span class="year-badge">{{ $anime['year'] }}</span>
                </div>
                
                <div class="anime-details">
                    <div class="detail-item">
                        <span class="detail-label">Genre:</span>
                        <span class="detail-value">{{ $anime['genre'] }}</span>
                    </div>
                    
                    <div class="detail-item">
                        <span class="detail-label">Studio:</span>
                        <span class="detail-value">{{ $anime['studio'] }}</span>
                    </div>
                    
                    <div class="detail-item">
                        <span class="detail-label">Episodes:</span>
                        <span class="detail-value">{{ $anime['episodes'] }}</span>
                    </div>
                    
                    <div class="detail-item">
                        <span class="detail-label">Rating:</span>
                        <span class="rating">⭐ {{ $anime['rating'] }}/10</span>
                    </div>
                </div>
                
                <div class="description">
                    {{ $anime['description'] }}
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="stats">
            <p class="highlight">Total Anime: {{ count($animes) }}</p>
            <p>Average Rating: 
                @php
                    $totalRating = 0;
                    foreach($animes as $anime) {
                        $totalRating += $anime['rating'];
                    }
                    $average = $totalRating / count($animes);
                @endphp
                {{ number_format($average, 1) }}/10
            </p>
        </div>
    </div>
</body>
</html>