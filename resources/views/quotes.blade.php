<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quotes Collection</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            color: #333;
            padding: 2rem 1rem;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        h1 {
            text-align: center;
            margin-bottom: 0.5rem;
            font-size: 1.8rem;
        }

        .count {
            text-align: center;
            color: #666;
            margin-bottom: 2rem;
        }

        /* Form */
        .form-box {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .form-box h2 {
            font-size: 1.1rem;
            margin-bottom: 1rem;
        }

        .form-row {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .form-row input {
            flex: 1;
            min-width: 150px;
            padding: 0.6rem 0.8rem;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 0.9rem;
        }

        .form-row input:focus {
            outline: none;
            border-color: #4a90d9;
        }

        .btn {
            padding: 0.6rem 1.2rem;
            background: #4a90d9;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 0.9rem;
            cursor: pointer;
        }

        .btn:hover { background: #3a7bc8; }

        /* Toast */
        .toast {
            position: fixed;
            top: 1rem;
            right: 1rem;
            padding: 0.8rem 1.2rem;
            border-radius: 6px;
            color: #fff;
            font-size: 0.9rem;
            transform: translateX(120%);
            transition: transform 0.3s ease;
            z-index: 100;
        }
        .toast.show { transform: translateX(0); }
        .toast--success { background: #34a853; }
        .toast--error { background: #ea4335; }

        /* Quote Cards */
        .quote-card {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 1.25rem 1.5rem;
            margin-bottom: 0.75rem;
        }

        .quote-text {
            font-style: italic;
            margin-bottom: 0.5rem;
            line-height: 1.6;
        }

        .quote-author {
            font-weight: 600;
            color: #4a90d9;
            font-size: 0.9rem;
        }

        .empty {
            text-align: center;
            color: #999;
            padding: 3rem;
        }
    </style>
</head>
<body>
    <div class="toast" id="toast"></div>

    <div class="container">
        <h1>Quotes Collection</h1>
        <p class="count"><span id="quoteCount">{{ count($quotes) }}</span> quotes</p>

        <!-- Add Quote Form -->
        <div class="form-box">
            <h2>Add a New Quote</h2>
            <form id="addQuoteForm" class="form-row">
                @csrf
                <input type="text" id="quoteInput" name="quote" placeholder="Enter a quote..." required>
                <input type="text" id="authorInput" name="author" placeholder="Author" required>
                <button type="submit" class="btn" id="submitBtn">Add</button>
            </form>
        </div>

        <!-- Quotes List -->
        <div id="quotesGrid">
            @forelse ($quotes as $q)
                <div class="quote-card">
                    <p class="quote-text">"{{ $q['quote'] }}"</p>
                    <p class="quote-author">— {{ $q['author'] }}</p>
                </div>
            @empty
                <div class="empty">No quotes yet. Add the first one!</div>
            @endforelse
        </div>
    </div>

    <script>
        const form = document.getElementById('addQuoteForm');
        const toast = document.getElementById('toast');

        function showToast(msg, type = 'success') {
            toast.textContent = msg;
            toast.className = `toast toast--${type} show`;
            setTimeout(() => toast.classList.remove('show'), 3000);
        }

        function escapeHtml(text) {
            const d = document.createElement('div');
            d.textContent = text;
            return d.innerHTML;
        }

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const quoteInput = document.getElementById('quoteInput');
            const authorInput = document.getElementById('authorInput');
            const submitBtn = document.getElementById('submitBtn');
            const quote = quoteInput.value.trim();
            const author = authorInput.value.trim();

            if (!quote || !author) {
                showToast('Please fill in both fields.', 'error');
                return;
            }

            submitBtn.disabled = true;
            submitBtn.textContent = 'Adding...';

            try {
                const res = await fetch('/api/quotes', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ quote, author }),
                });
                const data = await res.json();

                if (res.ok) {
                    showToast('Quote added!');
                    const empty = document.querySelector('.empty');
                    if (empty) empty.remove();

                    const grid = document.getElementById('quotesGrid');
                    const card = document.createElement('div');
                    card.className = 'quote-card';
                    card.innerHTML = `
                        <p class="quote-text">"${escapeHtml(data.data.quote)}"</p>
                        <p class="quote-author">— ${escapeHtml(data.data.author)}</p>
                    `;
                    grid.appendChild(card);

                    document.getElementById('quoteCount').textContent =
                        parseInt(document.getElementById('quoteCount').textContent) + 1;

                    quoteInput.value = '';
                    authorInput.value = '';
                } else {
                    const errors = data.errors ? Object.values(data.errors).flat().join(' ') : data.message;
                    showToast(errors || 'Validation failed.', 'error');
                }
            } catch {
                showToast('Some error.', 'error');
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Add';
            }
        });
    </script>
</body>
</html>
