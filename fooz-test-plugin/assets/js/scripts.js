document.addEventListener('DOMContentLoaded', () => {
    // Related Books AJAX
    const container = document.getElementById('fooz-related-books');
    if (container?.dataset.currentId && foozAjax) {
        const params = new URLSearchParams({
            action: 'fooz_get_books',
            nonce: foozAjax.nonce,
            current_id: container.dataset.currentId,
        });

        fetch(`${foozAjax.url}?${params}`)
            .then(res => res.json())
            .then(({ success, data }) => {
                if (!success || !data?.items?.length) {
                    return container.innerHTML = '<p>Brak powiązanych książek.</p>';
                }

                const list = document.createElement('ul');
                list.className = 'fooz-books-list';
                
                data.items.slice(0, 4).forEach(({ id, title, date, genres, excerpt, link }) => {
                    const li = document.createElement('li');
                    li.className = 'fooz-books-list__item';
                    
                    li.innerHTML = `
                        <h3 class="fooz-books-list__title">
                            <a href="${link}">${title}</a>
                        </h3>
                        <div class="fooz-books-list__meta">
                            <span class="fooz-books-list__date">${date}</span>
                            ${genres?.length ? `<span class="fooz-books-list__genres">${genres.join(', ')}</span>` : ''}
                        </div>
                        <p class="fooz-books-list__excerpt">${excerpt}</p>
                    `;
                    list.appendChild(li);
                });

                container.innerHTML = '';
                container.appendChild(list);
            })
            .catch(() => {
                container.innerHTML = '<p>Błąd ładowania powiązanych książek.</p>';
            });
    }

    // FAQ Accordion
    document.querySelectorAll('.fooz-faq-accordion').forEach(accordion => {
        accordion.querySelectorAll('.fooz-faq-item').forEach((item, index) => {
            const numberEl = item.querySelector('.fooz-faq-item__number');
            const questionBtn = item.querySelector('.fooz-faq-item__question');
            const answerEl = item.querySelector('.fooz-faq-item__answer');

            if (numberEl) numberEl.textContent = `${index + 1}.`;
            
            if (!questionBtn || !answerEl) return;

            answerEl.style.display = 'none';

            questionBtn.addEventListener('click', () => {
                const isOpen = item.classList.contains('is-open');
                
                accordion.querySelectorAll('.fooz-faq-item.is-open').forEach(otherItem => {
                    if (otherItem !== item) {
                        const otherAnswer = otherItem.querySelector('.fooz-faq-item__answer');
                        if (otherAnswer) {
                            otherItem.classList.remove('is-open');
                            otherAnswer.animate([
                                { maxHeight: otherAnswer.scrollHeight + 'px', opacity: 1 },
                                { maxHeight: '0px', opacity: 0 }
                            ], {
                                duration: 250,
                                easing: 'ease-out'
                            }).onfinish = () => {
                                otherAnswer.style.display = 'none';
                                otherAnswer.style.maxHeight = '';
                                otherAnswer.style.opacity = '';
                            };
                        }
                    }
                });

                if (isOpen) {
                    item.classList.remove('is-open');
                    answerEl.animate([
                        { maxHeight: answerEl.scrollHeight + 'px', opacity: 1 },
                        { maxHeight: '0px', opacity: 0 }
                    ], {
                        duration: 250,
                        easing: 'ease-out'
                    }).onfinish = () => {
                        answerEl.style.display = 'none';
                        answerEl.style.maxHeight = '';
                        answerEl.style.opacity = '';
                    };
                } else {
                    item.classList.add('is-open');
                    answerEl.style.display = 'block';
                    answerEl.style.opacity = '1';
                    answerEl.animate([
                        { maxHeight: '0px', opacity: 0 },
                        { maxHeight: answerEl.scrollHeight + 'px', opacity: 1 }
                    ], {
                        duration: 300,
                        easing: 'ease-in-out'
                    });
                }
            });
        });
    });
});
