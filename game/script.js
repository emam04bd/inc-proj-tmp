const cells = document.querySelectorAll(".cell");
const player1 = document.querySelector("#player1");
const player2 = document.querySelector("#player2");
const btn1 = document.querySelector("#player1-btn");
const btn2 = document.querySelector("#player2-btn");
const btn3 = document.querySelector("#draw-btn");

btn1.style.display = "none";
btn2.style.display = "none";
btn3.style.display = "none";

let board = ["", "", "", "", "", "", "", "", ""];
let currentPlayer = "X";
player1.style.backgroundColor = "#050";

cells.forEach((cell) => {
	cell.addEventListener("click", () => {
		const index = cell.getAttribute("data-index");
		if (!board[index]) {
			board[index] = currentPlayer;
			cell.textContent = currentPlayer;
			if (checkWinner()) {
				removeGrid();
				if (currentPlayer === "X") {
					btn1.style.display = "block";
				} else {
					btn2.style.display = "block";
				}
			} else if (board.every((cell) => cell)) {
				removeGrid();
				btn3.style.display = "block";
			} else {
				currentPlayer = currentPlayer === "X" ? "O" : "X";
				if (currentPlayer === "X") {
					player1.style.backgroundColor = "#050";
					player2.style.backgroundColor = "#000";
				} else {
					player1.style.backgroundColor = "#000";
					player2.style.backgroundColor = "#050";
				}
			}
		}
	});
});

function removeGrid() {
	document.querySelector("#players").style.display = "none";
}

function checkWinner() {
	const winningCombinations = [
		[0, 1, 2],
		[3, 4, 5],
		[6, 7, 8],
		[0, 3, 6],
		[1, 4, 7],
		[2, 5, 8],
		[0, 4, 8],
		[2, 4, 6],
	];

	return winningCombinations.some((combination) => {
		const [a, b, c] = combination;
		return board[a] && board[a] === board[b] && board[a] === board[c];
	});
}
