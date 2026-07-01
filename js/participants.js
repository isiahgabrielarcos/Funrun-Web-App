document.addEventListener('DOMContentLoaded', () => {
	const tbody    = document.getElementById('participantsBody');
	const statusEl = document.getElementById('status');

	// AJAX GET to load everyone from the backend
	fetch('api/participants.php')
		.then((res) => res.json())
		.then((data) => {
		if (data.status !== 'success') {
			statusEl.textContent = 'Failed to load participants.';
			return;
		}

		if (data.data.length === 0) {
			statusEl.textContent = 'No participants registered yet.';
			return;
		}

		statusEl.textContent = 'Total participants: ' + data.data.length;

		data.data.forEach((p, index) => {
			const row = document.createElement('tr');
			addCell(row, index + 1);
			addCell(row, p.fullname);
			addCell(row, p.birthday);
			addCell(row, p.gender);
			addCell(row, p.email);
			addCell(row, p.contact_no);
			tbody.appendChild(row);
		});
		})
		.catch(() => {
		statusEl.textContent = 'Something went wrong while loading.';
		});

	// Using textContent (not innerHTML) keeps user data safe from HTML injection
	function addCell(row, text) {
		const td = document.createElement('td');
		td.textContent = text;
		row.appendChild(td);
	}
});
