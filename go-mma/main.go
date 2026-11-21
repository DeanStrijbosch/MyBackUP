package main

import (
	"fmt"
	"image/color"
	"log"

	"github.com/hajimehoshi/ebiten/v2"
	"github.com/hajimehoshi/ebiten/v2/ebitenutil"
	"github.com/hajimehoshi/ebiten/v2/vector"
)

const (
	ScreenWidth  = 800
	ScreenHeight = 450
	GroundY      = 350
)

type State string

const (
	StateIdle      State = "Idle"
	StatePunching  State = "Punching"
	StateKicking   State = "Kicking"
	StateBlocking  State = "Blocking"
	StateGrappling State = "Grappling"
)

type Fighter struct {
	X, Y          float32
	VX, VY        float32
	Width, Height float32
	Health        float32
	Stamina       float32
	Color         color.Color
	State         State
	StateTimer    int
	IsGrounded    bool
	FacingRight   bool
}

type Game struct {
	Player1  Fighter
	Player2  Fighter
	GameOver bool
	Winner   string
}

func (f *Fighter) Update() {
	// Apply gravity
	if !f.IsGrounded {
		f.VY += 0.8
	}

	// Move
	f.X += f.VX
	f.Y += f.VY

	// Ground check
	if f.Y >= GroundY-f.Height {
		f.Y = GroundY - f.Height
		f.VY = 0
		f.IsGrounded = true
	}

	// Boundaries
	if f.X < 0 {
		f.X = 0
	}
	if f.X > ScreenWidth-f.Width {
		f.X = ScreenWidth - f.Width
	}

	// Regulate state timers & stamina
	if f.StateTimer > 0 {
		f.StateTimer--
		if f.StateTimer == 0 {
			f.State = StateIdle
		}
	} else if f.State != StateBlocking {
		f.State = StateIdle
	}

	// Stamina regen
	if f.Stamina < 100 {
		f.Stamina += 0.2
	}
}

func (g *Game) Update() error {
	if g.GameOver {
		if ebiten.IsKeyPressed(ebiten.KeyR) {
			g.initGame()
		}
		return nil
	}

	p1 := &g.Player1
	p2 := &g.Player2

	// --- PLAYER 1 CONTROLS (A/D: Move, W: Jump, F: Punch, G: Kick, H: Block, V: Takedown) ---
	p1.VX = 0
	if p1.State == StateIdle || p1.State == StateBlocking {
		if ebiten.IsKeyPressed(ebiten.KeyA) {
			p1.VX = -3
			p1.FacingRight = false
		}
		if ebiten.IsKeyPressed(ebiten.KeyD) {
			p1.VX = 3
			p1.FacingRight = true
		}
		if ebiten.IsKeyPressed(ebiten.KeyW) && p1.IsGrounded {
			p1.VY = -12
			p1.IsGrounded = false
		}

		if ebiten.IsKeyPressed(ebiten.KeyH) {
			p1.State = StateBlocking
		} else if p1.State == StateBlocking {
			p1.State = StateIdle
		}

		if ebiten.IsKeyPressed(ebiten.KeyF) && p1.StateTimer == 0 && p1.Stamina >= 10 {
			p1.State = StatePunching
			p1.StateTimer = 15
			p1.Stamina -= 10
			g.checkHit(p1, p2, 8, 40)
		}
		if ebiten.IsKeyPressed(ebiten.KeyG) && p1.StateTimer == 0 && p1.Stamina >= 15 {
			p1.State = StateKicking
			p1.StateTimer = 22
			p1.Stamina -= 15
			g.checkHit(p1, p2, 14, 55)
		}
		if ebiten.IsKeyPressed(ebiten.KeyV) && p1.StateTimer == 0 && p1.Stamina >= 25 {
			p1.State = StateGrappling
			p1.StateTimer = 30
			p1.Stamina -= 25
			g.checkHit(p1, p2, 22, 30) // Takedown / Submission move
		}
	}

	// --- PLAYER 2 CONTROLS (Left/Right: Move, Up: Jump, Num4: Punch, Num5: Kick, Num6: Block, Num2: Takedown) ---
	p2.VX = 0
	if p2.State == StateIdle || p2.State == StateBlocking {
		if ebiten.IsKeyPressed(ebiten.KeyLeft) {
			p2.VX = -3
			p2.FacingRight = false
		}
		if ebiten.IsKeyPressed(ebiten.KeyRight) {
			p2.VX = 3
			p2.FacingRight = true
		}
		if ebiten.IsKeyPressed(ebiten.KeyUp) && p2.IsGrounded {
			p2.VY = -12
			p2.IsGrounded = false
		}

		if ebiten.IsKeyPressed(ebiten.KeyNumpad6) {
			p2.State = StateBlocking
		} else if p2.State == StateBlocking {
			p2.State = StateIdle
		}

		if ebiten.IsKeyPressed(ebiten.KeyNumpad4) && p2.StateTimer == 0 && p2.Stamina >= 10 {
			p2.State = StatePunching
			p2.StateTimer = 15
			p2.Stamina -= 10
			g.checkHit(p2, p1, 8, 40)
		}
		if ebiten.IsKeyPressed(ebiten.KeyNumpad5) && p2.StateTimer == 0 && p2.Stamina >= 15 {
			p2.State = StateKicking
			p2.StateTimer = 22
			p2.Stamina -= 15
			g.checkHit(p2, p1, 14, 55)
		}
		if ebiten.IsKeyPressed(ebiten.KeyNumpad2) && p2.StateTimer == 0 && p2.Stamina >= 25 {
			p2.State = StateGrappling
			p2.StateTimer = 30
			p2.Stamina -= 25
			g.checkHit(p2, p1, 22, 30)
		}
	}

	p1.Update()
	p2.Update()

	// Check KO condition
	if p1.Health <= 0 {
		g.GameOver = true
		g.Winner = "Player 2 Wins by Knockout!"
	} else if p2.Health <= 0 {
		g.GameOver = true
		g.Winner = "Player 1 Wins by Knockout!"
	}

	return nil
}

func (g *Game) checkHit(attacker *Fighter, defender *Fighter, damage float32, reach float32) {
	dist := attacker.X - defender.X
	if dist < 0 {
		dist = -dist
	}

	// If defender is within reach range
	if dist <= reach {
		if defender.State == StateBlocking {
			damage /= 4 // Block reduces damage by 75%
		}
		defender.Health -= damage
		if defender.Health < 0 {
			defender.Health = 0
		}
	}
}

func (g *Game) Draw(screen *ebiten.Image) {
	// Canvas Background (Octagon Floor)
	vector.DrawFilledRect(screen, 0, GroundY, ScreenWidth, ScreenHeight-GroundY, color.RGBA{60, 60, 60, 255}, true)
	vector.StrokeLine(screen, 0, GroundY, ScreenWidth, GroundY, 4, color.RGBA{180, 0, 0, 255}, true)

	// Draw Fighters
	drawFighter(screen, g.Player1)
	drawFighter(screen, g.Player2)

	// UI: Health & Stamina Bars
	// Player 1 UI
	vector.DrawFilledRect(screen, 20, 20, 200, 20, color.RGBA{100, 0, 0, 255}, true)
	vector.DrawFilledRect(screen, 20, 20, g.Player1.Health*2, 20, color.RGBA{0, 200, 0, 255}, true)
	vector.DrawFilledRect(screen, 20, 45, g.Player1.Stamina*2, 8, color.RGBA{0, 150, 255, 255}, true)
	ebitenutil.DebugPrintAt(screen, "P1 (RED CORNER)", 20, 5)

	// Player 2 UI
	vector.DrawFilledRect(screen, ScreenWidth-220, 20, 200, 20, color.RGBA{100, 0, 0, 255}, true)
	vector.DrawFilledRect(screen, ScreenWidth-220, 20, g.Player2.Health*2, 20, color.RGBA{0, 200, 0, 255}, true)
	vector.DrawFilledRect(screen, ScreenWidth-220, 45, g.Player2.Stamina*2, 8, color.RGBA{0, 150, 255, 255}, true)
	ebitenutil.DebugPrintAt(screen, "P2 (BLUE CORNER)", ScreenWidth-220, 5)

	// Controls guide
	ebitenutil.DebugPrintAt(screen, "P1: [A/D] Move | [W] Jump | [F] Punch | [G] Kick | [H] Block | [V] Takedown", 20, ScreenHeight-35)
	ebitenutil.DebugPrintAt(screen, "P2: [Left/Right] Move | [Up] Jump | [Num4] Punch | [Num5] Kick | [Num6] Block | [Num2] Takedown", 20, ScreenHeight-20)

	// Game Over Message
	if g.GameOver {
		ebitenutil.DebugPrintAt(screen, fmt.Sprintf("GAME OVER: %s\nPress 'R' to Restart", g.Winner), ScreenWidth/2-110, ScreenHeight/2-20)
	}
}

func drawFighter(screen *ebiten.Image, f Fighter) {
	// Body
	vector.DrawFilledRect(screen, f.X, f.Y, f.Width, f.Height, f.Color, true)

	// Visual effect for attack extensions
	if f.State == StatePunching {
		px := f.X + f.Width
		if !f.FacingRight {
			px = f.X - 20
		}
		vector.DrawFilledRect(screen, px, f.Y+15, 20, 10, color.RGBA{255, 200, 0, 255}, true)
	} else if f.State == StateKicking {
		kx := f.X + f.Width
		if !f.FacingRight {
			kx = f.X - 30
		}
		vector.DrawFilledRect(screen, kx, f.Y+40, 30, 12, color.RGBA{255, 100, 0, 255}, true)
	} else if f.State == StateGrappling {
		gx := f.X + f.Width
		if !f.FacingRight {
			gx = f.X - 25
		}
		vector.DrawFilledRect(screen, gx, f.Y+25, 25, 30, color.RGBA{150, 0, 200, 255}, true)
	} else if f.State == StateBlocking {
		// Shield visual
		vector.DrawFilledRect(screen, f.X-5, f.Y-5, f.Width+10, f.Height+10, color.RGBA{200, 200, 200, 100}, true)
	}
}

func (g *Game) Layout(outsideWidth, outsideHeight int) (screenWidth, screenHeight int) {
	return ScreenWidth, ScreenHeight
}

func (g *Game) initGame() {
	g.GameOver = false
	g.Winner = ""
	g.Player1 = Fighter{
		X:           150,
		Y:           GroundY - 80,
		Width:       35,
		Height:      80,
		Health:      100,
		Stamina:     100,
		Color:       color.RGBA{220, 40, 40, 255}, // Red Corner
		FacingRight: true,
	}
	g.Player2 = Fighter{
		X:           ScreenWidth - 185,
		Y:           GroundY - 80,
		Width:       35,
		Height:      80,
		Health:      100,
		Stamina:     100,
		Color:       color.RGBA{40, 100, 220, 255}, // Blue Corner
		FacingRight: false,
	}
}

func main() {
	game := &Game{}
	game.initGame()

	ebiten.SetWindowSize(ScreenWidth, ScreenHeight)
	ebiten.SetWindowTitle("Go MMA - 2D Championship")

	if err := ebiten.RunGame(game); err != nil {
		log.Fatal(err)
	}
}
