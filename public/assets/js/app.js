/* تم إلغاء توجيه الأزرار اعتمادًا على نصها؛ كل زر له وظيفة محددة في صفحته أو في workflow-center.js. */
(() => {
  document.addEventListener('click', (event) => {
    const anchor = event.target.closest('a[href]');
    if (anchor && anchor.getAttribute('href') === '#') {
      event.preventDefault();
    }
  });
})();
