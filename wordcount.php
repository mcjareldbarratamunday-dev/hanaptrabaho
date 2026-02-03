<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Word Counter</title>
    <style>
        /* Modern CSS Reset & Design */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .form-container {
            background: #ffffff;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 450px;
        }

        h2 {
            margin-top: 0;
            color: #333;
            font-size: 1.5rem;
            text-align: center;
        }

        .input-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
        }

        textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            resize: vertical;
            min-height: 120px;
            box-sizing: border-box; /* Ensures padding doesn't break width */
            transition: border-color 0.3s ease;
        }

        textarea:focus {
            outline: none;
            border-color: #4A90E2;
        }

        .counter-container {
            display: flex;
            justify-content: space-between;
            font-size: 0.85rem;
            color: #777;
            margin-top: 5px;
        }

        .count-highlight {
            font-weight: bold;
            color: #4A90E2;
        }

        button {
            width: 100%;
            background-color: #4A90E2;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button:hover {
            background-color: #357ABD;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Send a Message</h2>
    
    <form action="#" method="POST">
        <div class="input-group">
            <label for="userInput">Your Message</label>
            <textarea 
                id="userInput" 
                name="userInput" 
                placeholder="Start typing here..."
                oninput="updateCount()"></textarea>
            
            <div class="counter-container">
                <span>Words: <span id="wordCount" class="count-highlight">0</span></span>
                <span>Characters: <span id="charCount" class="count-highlight">0</span></span>
            </div>
        </div>

        <button type="submit">Submit Entry</button>
    </form>
</div>

<script>
    function updateCount() {
        const text = document.getElementById("userInput").value.trim();
        
        // Logic for word count
        // We split by whitespace and filter out empty strings
        const words = text ? text.split(/\s+/).length : 0;
        
        // Logic for character count
        const chars = text.length;

        document.getElementById("wordCount").innerText = words;
        document.getElementById("charCount").innerText = chars;
    }
</script>

</body>
</html>