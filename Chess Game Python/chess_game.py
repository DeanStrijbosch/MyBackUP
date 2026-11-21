import chess_game
import chess.engine

# Exact path to the Stockfish engine executable
STOCKFISH_PATH = "stockfish-windows-x86-64-universal.exe"


def rating_to_skill(rating):
    rating = max(250, min(3200, rating))
    return int((rating - 250) / (3200 - 250) * 20)


def print_board(board):
    print()
    print(board)
    print()


def main():
    print("=" * 40)
    print("      PYTHON CHESS")
    print("=" * 40)

    try:
        rating = int(input("Choose AI rating (250-3200): "))
    except ValueError:
        rating = 1200

    board = chess.Board()

    engine = chess.engine.SimpleEngine.popen_uci(STOCKFISH_PATH)

    try:
        engine.configure(
            {
                "Skill Level": rating_to_skill(rating)
            }
        )
    except:
        pass

    print(f"\nAI Rating: {rating}")

    while not board.is_game_over():

        print_board(board)

        if board.turn == chess.WHITE:

            move_input = input(
                "Your move (example: e2e4): "
            )

            try:
                move = chess.Move.from_uci(move_input)

                if move not in board.legal_moves:
                    print("Illegal move!")
                    continue

                board.push(move)

            except:
                print("Invalid move!")
                continue

        else:

            print("AI is thinking...")

            result = engine.play(
                board,
                chess.engine.Limit(time=0.1)
            )

            board.push(result.move)

            print(f"AI plays: {result.move}")

    print_board(board)

    print("Game Over!")

    if board.is_checkmate():
        if board.turn == chess.WHITE:
            print("Black wins by checkmate!")
        else:
            print("White wins by checkmate!")
    elif board.is_stalemate():
        print("Draw by stalemate!")
    elif board.is_insufficient_material():
        print("Draw by insufficient material!")
    elif board.is_threefold_repetition():
        print("Draw by repetition!")
    elif board.is_draw():
        print("Draw!")

    engine.quit()


if __name__ == "__main__":
    main()
