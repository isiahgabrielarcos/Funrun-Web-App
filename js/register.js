document.addEventListener('DOMContentLoaded', () => {
	const form = document.getElementById('regForm');
	const msg  = document.getElementById('message');

	form.addEventListener('submit', (e) => {
		e.preventDefault(); // stop the normal submit so we can use AJAX

		const formData = new FormData(form); // collects all named inputs

		// AJAX POST to the PHP backend
		fetch('api/register.php', {
		method: 'POST',
		body: formData,
		})
		.then((res) => res.json())
		.then((data) => {
			if (data.status === 'success') {
			msg.className   = 'message success';
			msg.textContent = data.message + ' (ID: ' + data.id + ')';
			form.reset();
			} else {
			msg.className   = 'message error';
			msg.textContent = data.message;
			}
		})
		.catch(() => {
			msg.className   = 'message error';
			msg.textContent = 'Something went wrong. Please try again.';
		});
	});
});
