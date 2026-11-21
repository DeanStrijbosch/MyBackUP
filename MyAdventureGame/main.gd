extends Node2D

const PLAYER_SPEED := 220.0
const ENEMY_SPEED := 75.0
const WORLD_SIZE := Vector2(1200, 800)

var player_position := Vector2(400, 350)
var facing_direction := Vector2.DOWN
var player_health := 5
var coins := 0
var attack_timer := 0.0
var invincible_timer := 0.0

var enemies: Array[Dictionary] = []
var treasures: Array[Vector2] = []
var trees: Array[Vector2] = []

var game_over := false


func _ready() -> void:
	get_window().size = Vector2i(1000, 700)

	for i in range(12):
		trees.append(Vector2(
			70 + float((i * 173) % 1060),
			80 + float((i * 127) % 640)
		))

	for i in range(5):
		enemies.append({
			"pos": Vector2(180 + i * 180, 150 + (i % 2) * 350),
			"hp": 3
		})

	treasures.append(Vector2(650, 300))
	treasures.append(Vector2(850, 550))
	treasures.append(Vector2(250, 600))

	queue_redraw()


func _process(delta: float) -> void:
	if game_over:
		queue_redraw()
		return

	attack_timer = maxf(0.0, attack_timer - delta)
	invincible_timer = maxf(0.0, invincible_timer - delta)

	var direction := Vector2.ZERO

	if Input.is_key_pressed(KEY_A) or Input.is_key_pressed(KEY_LEFT):
		direction.x -= 1
	if Input.is_key_pressed(KEY_D) or Input.is_key_pressed(KEY_RIGHT):
		direction.x += 1
	if Input.is_key_pressed(KEY_W) or Input.is_key_pressed(KEY_UP):
		direction.y -= 1
	if Input.is_key_pressed(KEY_S) or Input.is_key_pressed(KEY_DOWN):
		direction.y += 1

	if direction.length() > 0:
		direction = direction.normalized()
		facing_direction = direction

	player_position += direction * PLAYER_SPEED * delta

	player_position.x = clampf(player_position.x, 24, WORLD_SIZE.x - 24)
	player_position.y = clampf(player_position.y, 24, WORLD_SIZE.y - 24)

	if Input.is_key_pressed(KEY_SPACE) and attack_timer <= 0:
		attack_timer = 0.35
		sword_attack()

	for enemy in enemies:
		var enemy_position: Vector2 = enemy["pos"]
		var distance := enemy_position.distance_to(player_position)

		if distance > 25:
			enemy_position += (
				(player_position - enemy_position).normalized()
				* ENEMY_SPEED * delta
			)
			enemy["pos"] = enemy_position

		if distance < 30 and invincible_timer <= 0:
			player_health -= 1
			invincible_timer = 1.0

			if player_health <= 0:
				game_over = true

	for i in range(treasures.size() - 1, -1, -1):
		if player_position.distance_to(treasures[i]) < 28:
			treasures.remove_at(i)
			coins += 1

	queue_redraw()


func sword_attack() -> void:
	for i in range(enemies.size() - 1, -1, -1):
		var enemy_position: Vector2 = enemies[i]["pos"]
		var to_enemy := enemy_position - player_position

		if (
			to_enemy.length() < 65
			and to_enemy.normalized().dot(facing_direction) > 0.25
		):
			enemies[i]["hp"] -= 1

			if enemies[i]["hp"] <= 0:
				enemies.remove_at(i)
				coins += 1


func _draw() -> void:
	# Grass
	draw_rect(
		Rect2(Vector2.ZERO, WORLD_SIZE),
		Color("#548b45")
	)

	# Grass details
	for i in range(100):
		var x := float((i * 97) % 1180)
		var y := float((i * 67) % 780)

		draw_rect(
			Rect2(x, y, 5, 3),
			Color("#69a653")
		)

	# Trees
	for tree in trees:
		draw_rect(
			Rect2(tree.x - 10, tree.y + 8, 20, 22),
			Color("#65432d")
		)

		draw_circle(
			tree + Vector2(0, 3),
			23,
			Color("#245b35")
		)

		draw_circle(
			tree + Vector2(-5, -4),
			17,
			Color("#347743")
		)

	# Golden coins
	for treasure in treasures:
		draw_circle(treasure, 10, Color("#f7c948"))
		draw_circle(treasure, 5, Color("#fff0a0"))

	# Enemies: green slimes
	for enemy in enemies:
		var p: Vector2 = enemy["pos"]

		draw_circle(p, 16, Color("#4ee06b"))
		draw_circle(p + Vector2(-5, -2), 3, Color.WHITE)
		draw_circle(p + Vector2(5, -2), 3, Color.WHITE)

		draw_circle(
			p + Vector2(-5, -2),
			1.5,
			Color.BLACK
		)

		draw_circle(
			p + Vector2(5, -2),
			1.5,
			Color.BLACK
		)

	# Player shadow
	draw_set_transform(
		Vector2(player_position.x, player_position.y + 12),
		0.0,
		Vector2(1.0, 0.4)
	)

	draw_circle(
		Vector2.ZERO,
		12.0,
		Color("#315332")
	)

	# Reset transform
	draw_set_transform(
		Vector2.ZERO,
		0.0,
		Vector2.ONE
	)

	# Player
	draw_rect(
		Rect2(player_position.x - 10, player_position.y - 9, 20, 22),
		Color("#3679d9")
	)

	draw_rect(
		Rect2(player_position.x - 8, player_position.y - 17, 16, 15),
		Color("#f0c39a")
	)

	draw_rect(
		Rect2(player_position.x - 10, player_position.y - 19, 20, 7),
		Color("#59391f")
	)

	draw_rect(
		Rect2(player_position.x - 8, player_position.y - 23, 17, 6),
		Color("#347c42")
	)

	# Sword attack
	if attack_timer > 0.15:
		var sword_start := player_position + facing_direction * 15
		var sword_end := player_position + facing_direction * 48

		draw_line(
			sword_start,
			sword_end,
			Color("#fff4c4"),
			7
		)

		draw_line(
			sword_start,
			sword_end,
			Color.WHITE,
			3
		)

	# HUD: health and coins
	draw_rect(
		Rect2(12, 12, 250, 82),
		Color("#203329")
	)

	draw_string(
		ThemeDB.fallback_font,
		Vector2(25, 35),
		"HERO",
		HORIZONTAL_ALIGNMENT_LEFT,
		-1,
		16,
		Color.WHITE
	)

	draw_string(
		ThemeDB.fallback_font,
		Vector2(25, 59),
		"Health: " + str(maxi(player_health, 0)),
		HORIZONTAL_ALIGNMENT_LEFT,
		-1,
		18,
		Color("#ff7777")
	)

	draw_string(
		ThemeDB.fallback_font,
		Vector2(25, 82),
		"Coins: " + str(coins),
		HORIZONTAL_ALIGNMENT_LEFT,
		-1,
		18,
		Color("#ffdf62")
	)

	draw_string(
		ThemeDB.fallback_font,
		Vector2(700, 30),
		"WASD / Arrows: Move",
		HORIZONTAL_ALIGNMENT_LEFT,
		-1,
		16,
		Color.WHITE
	)

	draw_string(
		ThemeDB.fallback_font,
		Vector2(700, 53),
		"SPACE: Sword attack",
		HORIZONTAL_ALIGNMENT_LEFT,
		-1,
		16,
		Color.WHITE
	)

	# Game over
	if game_over:
		draw_rect(
			Rect2(250, 270, 500, 120),
			Color("#203329")
		)

		draw_string(
			ThemeDB.fallback_font,
			Vector2(385, 320),
			"GAME OVER",
			HORIZONTAL_ALIGNMENT_LEFT,
			-1,
			36,
			Color("#ff7777")
		)

		draw_string(
			ThemeDB.fallback_font,
			Vector2(355, 355),
			"Restart to try again.",
			HORIZONTAL_ALIGNMENT_LEFT,
			-1,
			18,
			Color.WHITE
		)
