import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const chatbotReplies = [
    { keywords: ['hello', 'hi', 'hey'], reply: 'Hello! I am Books101 assistant. I can help you find books, pricing, and checkout support.' },
    { keywords: ['fiction', 'novel', 'story', 'drama'], reply: 'Our fiction collection includes modern novels, classics, and emotional storytelling picks. Try searching for “Fiction” in the library.' },
    { keywords: ['romance', 'love'], reply: 'For romance readers, we recommend warm emotional stories, contemporary love stories, and heartfelt character-driven novels.' },
    { keywords: ['price', 'cost', 'cheap', 'expensive'], reply: 'Our books range from affordable picks to premium editions. Browse the library and pick the title that suits your budget.' },
    { keywords: ['buy', 'purchase', 'checkout', 'pay'], reply: 'To purchase a book, open any title and click Buy Now. You can choose between PayPal or Mastercard on the payment page.' },
    { keywords: ['wishlist', 'save', 'favorite'], reply: 'Use the Add to Wishlist button on a book page to save it for later. You can view saved titles in the wishlist list.' },
    { keywords: ['help', 'support', 'problem'], reply: 'I can help with book recommendations, pricing, wishlist, and checkout questions. Just ask me anything about the store.' },
];

function getChatbotReply(message) {
    const text = message.toLowerCase();

    for (const item of chatbotReplies) {
        if (item.keywords.some(keyword => text.includes(keyword))) {
            return item.reply;
        }
    }

    return 'I can help with book suggestions, loyalty, wishlist, and payment questions. Try asking for fiction, romance, pricing, or checkout help.';
}

function setupChatbot() {
    if (document.getElementById('books101-chatbot')) {
        return;
    }

    const wrapper = document.createElement('div');
    wrapper.id = 'books101-chatbot';
    wrapper.className = 'fixed bottom-6 right-6 z-50 font-sans';
    wrapper.innerHTML = `
        <div class="chatbot-panel hidden w-[340px] max-w-[calc(100vw-2rem)] overflow-hidden rounded-3xl border border-white/10 bg-[#111111]/95 text-white shadow-2xl shadow-black/40 backdrop-blur-xl">
            <div class="flex items-center justify-between border-b border-white/10 bg-[#1a1a1a] px-4 py-3">
                <div class="flex items-center gap-3">
                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-[#f53003] text-sm font-bold">AI</div>
                    <div>
                        <p class="text-sm font-bold">Books101 Assistant</p>
                        <p class="text-[10px] uppercase tracking-[0.2em] text-white/40">Online</p>
                    </div>
                </div>
                <button type="button" data-chatbot-close class="text-lg text-white/60 hover:text-white">✕</button>
            </div>

            <div class="space-y-3 bg-[#0d0d0d] p-4 text-sm">
                <div class="max-w-[85%] rounded-2xl rounded-bl-md bg-white/5 px-3 py-2 text-white/80">
                    Hi! I can help you discover books and answer checkout questions.
                </div>
                <div id="chatbot-messages" class="space-y-3"></div>
            </div>

            <form id="chatbot-form" class="border-t border-white/10 bg-[#111111] p-3">
                <div class="flex gap-2">
                    <input id="chatbot-input" type="text" placeholder="Ask about books, payment, wishlist..." class="w-full rounded-2xl border border-white/10 bg-white/5 px-3 py-2 text-sm text-white placeholder:text-white/30 focus:border-[#f53003] focus:outline-none" />
                    <button type="submit" class="rounded-2xl bg-[#f53003] px-3 py-2 text-sm font-bold text-white hover:bg-[#ff4433]">Send</button>
                </div>
            </form>
        </div>

        <button type="button" data-chatbot-toggle class="flex h-16 w-16 items-center justify-center rounded-full bg-[#f53003] text-2xl shadow-2xl shadow-[#f53003]/30 transition hover:scale-105 hover:bg-[#ff4433]">
            💬
        </button>
    `;

    document.body.appendChild(wrapper);

    const panel = wrapper.querySelector('.chatbot-panel');
    const toggleButton = wrapper.querySelector('[data-chatbot-toggle]');
    const closeButton = wrapper.querySelector('[data-chatbot-close]');
    const form = document.getElementById('chatbot-form');
    const input = document.getElementById('chatbot-input');
    const messages = document.getElementById('chatbot-messages');

    const addMessage = (text, isUser = false) => {
        const row = document.createElement('div');
        row.className = 'max-w-[85%] rounded-2xl px-3 py-2 text-sm ' + (isUser ? 'ml-auto rounded-br-md bg-[#f53003] text-white' : 'rounded-bl-md bg-white/5 text-white/80');
        row.textContent = text;
        messages.appendChild(row);
        messages.scrollTop = messages.scrollHeight;
    };

    const togglePanel = () => {
        panel.classList.toggle('hidden');
        toggleButton.classList.toggle('hidden');
        if (!panel.classList.contains('hidden')) {
            input.focus();
        }
    };

    toggleButton.addEventListener('click', togglePanel);
    closeButton.addEventListener('click', togglePanel);

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        const value = input.value.trim();
        if (!value) {
            return;
        }

        addMessage(value, true);
        input.value = '';

        const reply = getChatbotReply(value);
        setTimeout(() => addMessage(reply), 350);
    });
}

document.addEventListener('DOMContentLoaded', setupChatbot);
