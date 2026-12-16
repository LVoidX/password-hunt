'use strict';

const form = document.getElementById('guess-form');
const guessResult = document.getElementById('guess-result');
const hintButton = document.getElementById('hint-button');
const hintList = document.getElementById('hint-list');
const guessInput = document.getElementById('guess');

form.addEventListener('submit', async (event) => {
	event.preventDefault();

	const targetId = form.dataset.targetId;

	try {
		const response = await fetch(`/api/targets/${targetId}/guess`, {
			method: 'POST',
			headers: { 'Content-Type': 'application/json' },
			body: JSON.stringify({ guess: guessInput.value.trim() }),
		});
		const data = await response.json();

		if (!response.ok) {
			throw new Error(data.error || `Request failed (${response.status})`);
		}

		if (typeof data.correct !== 'boolean') {
			throw new Error('Invalid response from server');
		}

		guessResult.textContent = data.correct ? 'Correct!' : 'Wrong, try again';
	} catch (error) {
		guessResult.textContent = error instanceof Error ? error.message : 'Something went wrong.';
	}
});

hintButton.addEventListener('click', async () => {
	const targetId = form.dataset.targetId;

	try {
		const response = await fetch(`/api/targets/${targetId}/hint`, {
			method: 'POST',
		});
		const data = await response.json();

		if (!response.ok) {
			throw new Error(data.error || `Request failed (${response.status})`);
		}

		if (data.hint === null) {
			hintButton.disabled = true;
			return;
		}

		if (typeof data.hint !== 'string') {
			throw new Error('Invalid response from server');
		}

		const hintItem = document.createElement('li');
		hintItem.textContent = data.hint;
		hintList.append(hintItem);
	} catch (error) {
		guessResult.textContent = error instanceof Error ? error.message : 'Something went wrong.';
	}
});
