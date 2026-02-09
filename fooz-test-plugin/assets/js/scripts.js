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

	// 2. FAQ ACCORDION
	const accordions = document.querySelectorAll('.fooz-faq-accordion');
	accordions.forEach(accordion => {
		const items = accordion.querySelectorAll('.fooz-faq-item');
		items.forEach((item, index) => {
			const numberEl = item.querySelector('.fooz-faq-item__number');
			const questionButton = item.querySelector('.fooz-faq-item__question');
			const answerEl = item.querySelector('.fooz-faq-item__answer');

			if (numberEl) numberEl.textContent = (index + 1) + '.';

			if (!questionButton || !answerEl) return;

			answerEl.style.display = 'none';

			questionButton.addEventListener('click', () => {
				const isOpen = item.classList.contains('is-open');
				if (isOpen) {
					item.classList.remove('is-open');
					answerEl.style.maxHeight = answerEl.scrollHeight + 'px';
					answerEl.offsetHeight;
					answerEl.style.maxHeight = '0';
					answerEl.style.opacity = '0';
					setTimeout(() => {
						answerEl.style.display = 'none';
						answerEl.style.maxHeight = '';
						answerEl.style.opacity = '';
					}, 300);
				} else {
					items.forEach(otherItem => {
						if (otherItem !== item) {
							const otherAnswer = otherItem.querySelector('.fooz-faq-item__answer');
							if (otherAnswer && otherItem.classList.contains('is-open')) {
								otherItem.classList.remove('is-open');
								otherAnswer.style.maxHeight = otherAnswer.scrollHeight + 'px';
								otherAnswer.offsetHeight;
								otherAnswer.style.maxHeight = '0';
								otherAnswer.style.opacity = '0';
							}
						}
					});

					item.classList.add('is-open');
					answerEl.style.display = 'block';
					answerEl.style.opacity = '1';
					answerEl.style.maxHeight = answerEl.scrollHeight + 'px';
				}
			});
		});
	});
});
