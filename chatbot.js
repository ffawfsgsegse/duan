/**
 * AIChatbot - Trợ lý AI Cổng Dịch vụ công Thông minh
 * Tích hợp trực tiếp Client-side (Pure JS)
 */

const AIChatbot = {
    apiKey: localStorage.getItem('GEMINI_API_KEY') || '',
    isThinking: false,

    // Tri thức nội bộ xử lý câu hỏi thường gặp về Dịch vụ công
    knowledgeBase: [
        {
            keywords: ['tạm trú', 'đăng ký tạm trú', 'tam tru'],
            response: `📌 **Thủ tục Đăng ký Tạm trú:**\n- **Hồ sơ cần có:** Tờ khai thay đổi thông tin cư trú (CT01), Giấy tờ chứng minh chỗ ở hợp pháp (Hợp đồng thuê nhà/sổ đỏ).\n- **Thời hạn giải quyết:** 03 ngày làm việc.\n- **Lệ phí:** 15.000 VNĐ (trực tuyến).\n👉 Bạn có thể chọn mục **Thủ tục hành chính -> Đăng ký tạm trú** để điền form ngay.`
        },
        {
            keywords: ['thường trú', 'đăng ký thường trú', 'thuong tru'],
            response: `📌 **Thủ tục Đăng ký Thường trú:**\n- **Hồ sơ cần có:** Tờ khai CT01, Giấy tờ chứng minh chỗ ở hợp pháp thuộc quyền sở hữu hoặc được chủ hộ đồng ý.\n- **Thời hạn giải quyết:** 07 ngày làm việc.\n👉 Hãy mở mục **Thủ tục hành chính -> Đăng ký thường trú** trên hệ thống để xem chi tiết.`
        },
        {
            keywords: ['căn cước', 'cccd', 'can cuoc', 'thẻ căn cước', 'cấp lại căn cước', 'cấp đổi căn cước'],
            response: `💳 **Thủ tục Cấp / Đổi / Cấp lại Thẻ Căn cước:**\n- Từ 01/07/2024, Luật Căn cước mới có hiệu lực áp dụng cho công dân mọi lứa tuổi (dưới 6 tuổi, 6-14 tuổi và từ 14 tuổi).\n- **Các bước:** Thu nhận thông tin nhân dạng & sinh trắc học (vân tay, mống mắt, ảnh chân dung).\n👉 Bạn có thể làm thủ tục trực tuyến tại mục **Thủ tục hành chính -> Cấp thẻ Căn cước**.`
        },
        {
            keywords: ['lý lịch tư pháp', 'ly lich tu phap', 'lltp'],
            response: `📜 **Thủ tục Cấp Phiếu Lý lịch tư pháp:**\n- **Hồ sơ:** Tờ khai yêu cầu cấp Phiếu LLTP, Bản sao CCCD/Hộ chiếu.\n- **Cấp qua VNeID:** Bạn có thể đăng ký cấp Phiếu LLTP trực tuyến ngay trên ứng dụng VNeID hoặc Cổng dịch vụ công.\n👉 Vào mục **Thủ tục hành chính -> Cấp phiếu lý lịch tư pháp**.`
        },
        {
            keywords: ['phản ánh', 'phan anh', 'hiện trường', 'hien truong', 'rác', 'cháy', 'ô nhiễm'],
            response: `📣 **Gửi Phản ánh Hiện trường:**\n- Hệ thống tiếp nhận các phản ánh về: Môi trường, Trật tự công cộng, PCCC, An toàn hạ tầng, Y tế,...\n- Có thể đính kèm hình ảnh và vị trí tọa độ thực tế.\n👉 Bạn nhấn vào nút **"Quản lý phản ánh"** hoặc chọn các danh mục phản ánh ngay trên trang chủ để gửi!`
        },
        {
            keywords: ['hộ chiếu', 'ho chieu', 'passport'],
            response: `✈️ **Cấp Hộ chiếu phổ thông:**\n- Thực hiện trực tuyến 100% qua Cổng dịch vụ công.\n- **Hồ sơ cần chuẩn bị:** Ảnh 4x6 nền trắng chuẩn ICAO, CCCD gắn chip.\n- **Thời gian nhận:** 08 ngày làm việc (gửi về tận nhà qua bưu điện).`
        },
        {
            keywords: ['sức khỏe', 'suc khoe', 'sổ sức khỏe'],
            response: `🏥 **Hồ sơ Sức khỏe điện tử:**\n- Hệ thống tích hợp Sổ sức khỏe điện tử, Giấy chuyển tuyến, Giấy hẹn khám lại và tra cứu Nhà thuốc.\n👉 Mở mục **Hồ sơ sức khỏe** trên bảng dịch vụ để sử dụng.`
        },
        {
            keywords: ['xin chào', 'chào', 'hi', 'hello', 'trợ lý', 'giúp'],
            response: `Xin chào! Tôi là **Trợ lý AI Cổng Dịch vụ công Thông minh** 🤖.\nTôi có thể giúp bạn tra cứu quy trình, hồ sơ thủ tục hành chính (Tạm trú, Căn cước, Lý lịch tư pháp, Hộ chiếu, Phản ánh hiện trường,...).\n\nBạn cần tôi hỗ trợ thông tin gì hôm nay?`
        }
    ],

    init() {
        this.injectStyles();
        this.injectHTML();
        this.bindEvents();
    },

    injectStyles() {
        if (document.getElementById('ai-chatbot-styles')) return;
        const style = document.createElement('style');
        style.id = 'ai-chatbot-styles';
        style.innerHTML = `
            /* Floating Action Button */
            .ai-fab {
                position: fixed; bottom: 30px; right: 30px; width: 60px; height: 60px;
                border-radius: 50%; background: linear-gradient(135deg, #004a99, #0066cc);
                color: white; border: none; box-shadow: 0 10px 25px rgba(0, 74, 153, 0.4);
                cursor: pointer; z-index: 9999; display: flex; align-items: center; justify-content: center;
                font-size: 26px; transition: transform 0.3s, box-shadow 0.3s;
            }
            .ai-fab:hover { transform: scale(1.1); box-shadow: 0 15px 30px rgba(0, 74, 153, 0.6); }

            /* Chat Window Container */
            .ai-chat-window {
                position: fixed; bottom: 100px; right: 30px; width: 380px; height: 550px;
                max-width: calc(100vw - 40px); max-height: calc(100vh - 120px);
                background: #ffffff; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.15);
                z-index: 9999; display: none; flex-direction: column; overflow: hidden;
                border: 1px solid #e2e8f0; animation: aiSlideUp 0.3s ease-out forwards;
            }
            @keyframes aiSlideUp {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }

            /* Header */
            .ai-chat-header {
                background: linear-gradient(135deg, #004a99, #002d5e); color: white;
                padding: 16px 20px; display: flex; align-items: center; justify-content: space-between;
            }
            .ai-chat-header .title { font-weight: 700; font-size: 16px; display: flex; align-items: center; gap: 8px; }
            .ai-chat-header .actions { display: flex; gap: 10px; }
            .ai-header-btn { background: rgba(255,255,255,0.2); border: none; color: white; width: 30px; height: 30px; border-radius: 8px; cursor: pointer; }
            .ai-header-btn:hover { background: rgba(255,255,255,0.3); }

            /* Message Area */
            .ai-chat-body { flex: 1; padding: 15px; overflow-y: auto; background: #f8fafc; display: flex; flex-direction: column; gap: 12px; }

            /* Bubbles */
            .ai-msg { max-width: 82%; padding: 12px 16px; border-radius: 16px; font-size: 14px; line-height: 1.5; word-break: break-word; }
            .ai-msg.user { background: #004a99; color: white; align-self: flex-end; border-bottom-right-radius: 4px; }
            .ai-msg.bot { background: white; color: #1e293b; align-self: flex-start; border-bottom-left-radius: 4px; box-shadow: 0 2px 6px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; }

            /* Quick prompts */
            .ai-quick-prompts { display: flex; flex-wrap: wrap; gap: 6px; padding: 0 15px 10px; background: #f8fafc; }
            .ai-prompt-chip {
                background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd;
                padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 500;
                cursor: pointer; transition: 0.2s;
            }
            .ai-prompt-chip:hover { background: #0284c7; color: white; }

            /* Footer Input */
            .ai-chat-footer { padding: 12px 15px; background: white; border-top: 1px solid #e2e8f0; display: flex; gap: 8px; align-items: center; }
            .ai-chat-input { flex: 1; border: 1px solid #cbd5e1; padding: 10px 14px; border-radius: 12px; outline: none; font-size: 14px; transition: 0.2s; }
            .ai-chat-input:focus { border-color: #004a99; box-shadow: 0 0 0 3px rgba(0,74,153,0.1); }
            .ai-send-btn { background: #004a99; color: white; border: none; padding: 10px 16px; border-radius: 12px; cursor: pointer; font-weight: 600; }
            .ai-send-btn:hover { background: #003366; }

            /* Typing Indicator */
            .ai-typing { display: flex; gap: 4px; align-items: center; padding: 8px 12px; background: white; border-radius: 12px; width: fit-content; }
            .ai-typing span { width: 6px; height: 6px; background: #94a3b8; border-radius: 50%; animation: aiBlink 1.4s infinite ease-in-out both; }
            .ai-typing span:nth-child(1) { animation-delay: -0.32s; }
            .ai-typing span:nth-child(2) { animation-delay: -0.16s; }
            @keyframes aiBlink { 0%, 80%, 100% { opacity: 0.3; transform: scale(0.8); } 40% { opacity: 1; transform: scale(1.1); } }
        `;
        document.head.appendChild(style);
    },

    injectHTML() {
        if (document.getElementById('ai-chat-container')) return;
        const div = document.createElement('div');
        div.id = 'ai-chat-container';
        div.innerHTML = `
            <button class="ai-fab" id="ai-fab-btn" title="Trợ lý AI Hỗ trợ">
                <i class="fas fa-robot"></i>
            </button>

            <div class="ai-chat-window" id="ai-chat-window">
                <div class="ai-chat-header">
                    <div class="title"><i class="fas fa-robot"></i> Trợ lý AI Dịch vụ công</div>
                    <div class="actions">
                        <button class="ai-header-btn" id="ai-config-btn" title="Cấu hình Gemini API Key"><i class="fas fa-key"></i></button>
                        <button class="ai-header-btn" id="ai-close-btn" title="Đóng"><i class="fas fa-times"></i></button>
                    </div>
                </div>

                <div class="ai-chat-body" id="ai-chat-body">
                    <div class="ai-msg bot">
                        Xin chào! Tôi là **Trợ lý AI Dịch vụ công** 🤖.<br>Bạn có thể hỏi tôi bất kỳ thắc mắc nào về thủ tục hành chính, đăng ký tạm trú, cấp Căn cước, lý lịch tư pháp hoặc gửi phản ánh hiện trường.
                    </div>
                </div>

                <div class="ai-quick-prompts">
                    <div class="ai-prompt-chip" onclick="AIChatbot.sendQuickMessage('Đăng ký tạm trú cần những gì?')">Đăng ký tạm trú</div>
                    <div class="ai-prompt-chip" onclick="AIChatbot.sendQuickMessage('Thủ tục cấp đổi Căn cước')">Cấp đổi Căn cước</div>
                    <div class="ai-prompt-chip" onclick="AIChatbot.sendQuickMessage('Cấp phiếu lý lịch tư pháp')">Lý lịch tư pháp</div>
                    <div class="ai-prompt-chip" onclick="AIChatbot.sendQuickMessage('Cách gửi phản ánh hiện trường')">Gửi phản ánh</div>
                </div>

                <div class="ai-chat-footer">
                    <input type="text" class="ai-chat-input" id="ai-chat-input" placeholder="Nhập câu hỏi của bạn..." onkeypress="if(event.key==='Enter') AIChatbot.sendMessage()">
                    <button class="ai-send-btn" onclick="AIChatbot.sendMessage()"><i class="fas fa-paper-plane"></i></button>
                </div>
            </div>
        `;
        document.body.appendChild(div);
    },

    bindEvents() {
        const fab = document.getElementById('ai-fab-btn');
        const win = document.getElementById('ai-chat-window');
        const closeBtn = document.getElementById('ai-close-btn');
        const configBtn = document.getElementById('ai-config-btn');

        fab.addEventListener('click', () => this.toggleChat());
        closeBtn.addEventListener('click', () => this.toggleChat(false));
        
        configBtn.addEventListener('click', () => {
            const key = prompt('Nhập Google Gemini API Key của bạn (nếu có để mở rộng câu hỏi tự do):', this.apiKey);
            if (key !== null) {
                this.apiKey = key.trim();
                localStorage.setItem('GEMINI_API_KEY', this.apiKey);
                alert(this.apiKey ? 'Đã lưu Gemini API Key thành công!' : 'Đã xóa API Key. Chatbot sẽ dùng trí tuệ tự động nội bộ.');
            }
        });

        // Bắt sự kiện bấm nút "Bắt đầu hỏi" ở widget demo.php nếu có
        document.addEventListener('DOMContentLoaded', () => {
            const widgetBtns = document.querySelectorAll('.ai-widget button, .ai-widget .btn-widget');
            widgetBtns.forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.preventDefault();
                    this.toggleChat(true);
                });
            });
        });
    },

    toggleChat(show = null) {
        const win = document.getElementById('ai-chat-window');
        if (!win) return;
        if (show === null) {
            win.style.display = (win.style.display === 'flex') ? 'none' : 'flex';
        } else {
            win.style.display = show ? 'flex' : 'none';
        }
        if (win.style.display === 'flex') {
            document.getElementById('ai-chat-input').focus();
        }
    },

    sendQuickMessage(text) {
        document.getElementById('ai-chat-input').value = text;
        this.sendMessage();
    },

    async sendMessage() {
        const input = document.getElementById('ai-chat-input');
        const text = input.value.trim();
        if (!text || this.isThinking) return;

        this.appendMessage('user', text);
        input.value = '';

        this.showTyping();
        this.isThinking = true;

        try {
            let botReply = '';

            // Nếu người dùng đã cài API Key -> Ưu tiên gọi Gemini API
            if (this.apiKey) {
                botReply = await this.callGeminiAPI(text);
            } else {
                // Sử dụng Tra cứu tự động nội bộ
                await new Promise(r => setTimeout(r, 600)); // Giả lập suy nghĩ
                botReply = this.findKnowledgeBaseReply(text);
            }

            this.hideTyping();
            this.appendMessage('bot', botReply);
        } catch (error) {
            console.error('Chatbot Error:', error);
            this.hideTyping();
            this.appendMessage('bot', '⚠️ Không thể kết nối Gemini API. Đang sử dụng câu trả lời mặc định:\n\n' + this.findKnowledgeBaseReply(text));
        } finally {
            this.isThinking = false;
        }
    },

    findKnowledgeBaseReply(userQuery) {
        const queryLower = userQuery.toLowerCase();
        for (const item of this.knowledgeBase) {
            if (item.keywords.some(kw => queryLower.includes(kw))) {
                return item.response;
            }
        }
        return `Tôi đã ghi nhận câu hỏi: **"${userQuery}"**.\n\nHệ thống Dịch vụ công tiếp nhận giải đáp các thủ tục về:\n- **Đăng ký Tạm trú / Thường trú**\n- **Thẻ Căn cước / CCCD**\n- **Phiếu Lý lịch tư pháp**\n- **Gửi Phản ánh hiện trường**\n\nBạn vui lòng chọn một trong các gợi ý phía dưới hoặc nêu rõ hơn tên thủ tục nhé!`;
    },

    async callGeminiAPI(promptText) {
        const systemPrompt = `Bạn là Trợ lý AI thông minh chuyên tư vấn Dịch vụ công và Thủ tục hành chính Việt Nam. Hãy trả lời ngắn gọn, lịch sự, rõ ràng, định dạng Markdown (in đậm, gạch đầu dòng).`;
        const url = `https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=${this.apiKey}`;
        
        const response = await fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                contents: [{
                    parts: [{ text: `${systemPrompt}\n\nCâu hỏi người dùng: ${promptText}` }]
                }]
            })
        });

        if (!response.ok) {
            throw new Error(`Gemini API error status: ${response.status}`);
        }

        const data = await response.json();
        return data.candidates[0].content.parts[0].text;
    },

    appendMessage(sender, text) {
        const body = document.getElementById('ai-chat-body');
        const msgDiv = document.createElement('div');
        msgDiv.className = `ai-msg ${sender}`;
        
        // Format đơn giản cho markdown
        let formatted = text
            .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
            .replace(/\n/g, '<br>');

        msgDiv.innerHTML = formatted;
        body.appendChild(msgDiv);
        body.scrollTop = body.scrollHeight;
    },

    showTyping() {
        const body = document.getElementById('ai-chat-body');
        const typingDiv = document.createElement('div');
        typingDiv.id = 'ai-typing-indicator';
        typingDiv.className = 'ai-msg bot';
        typingDiv.innerHTML = `<div class="ai-typing"><span></span><span></span><span></span></div>`;
        body.appendChild(typingDiv);
        body.scrollTop = body.scrollHeight;
    },

    hideTyping() {
        const indicator = document.getElementById('ai-typing-indicator');
        if (indicator) indicator.remove();
    }
};

// Auto Init Chatbot
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => AIChatbot.init());
} else {
    AIChatbot.init();
}
