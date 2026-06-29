document.addEventListener("DOMContentLoaded", () => {

    const container = document.getElementById('notifications-container');

    if (window.eventsNotifications && container) {
        window.eventsNotifications.forEach(event => {

            // استثناء الادمن
            if(event.user_role === 'admin') return;

            // تنسيق التاريخ يوم-شهر-سنة
            const date = new Date(event.event_time);
            const day = String(date.getDate()).padStart(2,'0');
            const month = String(date.getMonth() + 1).padStart(2,'0');
            const year = date.getFullYear();
            const formattedDate = `${day}-${month}-${year}`;

            // إنشاء الإشعار
            const div = document.createElement('div');
            div.classList.add('notification');

            div.innerHTML = `
                <button class="close-btn">&times;</button>
                <p>We are pleased to announce that <strong>reHOPE</strong> has organized an event titled "<strong>${event.title}</strong>" on <strong>${formattedDate}</strong>, organized by <strong>${event.user_name}</strong>.</p>
                <p>We look forward to your participation!</p>
            `;

            container.appendChild(div);

            // ظهور سلس
            setTimeout(() => div.classList.add('show'), 50);

            // زر الإغلاق
            div.querySelector('.close-btn').addEventListener('click', () => {
                div.remove();
            });

            // ✅ تم إزالة الاختفاء التلقائي
        });
    }
});
