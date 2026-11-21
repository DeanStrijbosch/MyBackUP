#define LED 6            // PWM pin (~6) for LED brightness
#define BUTTON 4         // connect button to D4
#define BUZZER 5         // connect buzzer to D5
int potentiometer = A0;  // assign potentiometer to pin A0

int button_state = LOW;
int last_button_state = LOW;
bool led_on = false;
bool song_playing = false;

// Extended Super Mario Bros. theme melody (frequencies in Hz, 0 = rest)
const int melody[] = {
  // Section 1: Main intro & hook[cite: 5]
  659, 659, 0, 659, 0, 523, 659, 0,
  784, 0, 0, 0, 392, 0, 0, 0,

  // Section 2: First turnaround[cite: 5]
  523, 0, 0, 392, 0, 0, 330, 0,
  0, 440, 0, 494, 0, 466, 440, 0,

  392, 659, 784, 880, 0, 698, 784, 0,
  659, 0, 523, 587, 494, 0, 0, 0,

  // Section 3: Second turnaround[cite: 5]
  523, 0, 0, 392, 0, 0, 330, 0,
  0, 440, 0, 494, 0, 466, 440, 0,

  392, 659, 784, 880, 0, 698, 784, 0,
  659, 0, 523, 587, 494, 0, 0, 0,

  // Section 4: Bouncing chorus / bridge[cite: 5]
  0, 784, 740, 698, 622, 0, 659, 0,
  415, 440, 523, 0, 440, 523, 587, 0,

  0, 784, 740, 698, 622, 0, 659, 0,
  1046, 0, 1046, 1046, 0, 0, 0, 0,

  // Section 5: Second half of bridge[cite: 5]
  0, 784, 740, 698, 622, 0, 659, 0,
  415, 440, 523, 0, 440, 523, 587, 0,

  0, 622, 0, 0, 587, 0, 0, 523,
  0, 0, 0, 0, 0, 0, 0, 0
};

// Note durations (4 = quarter note, 8 = eighth note, 2 = half note)[cite: 5]
const int noteDurations[] = {
  8, 8, 8, 8, 8, 8, 8, 8,
  4, 8, 8, 8, 4, 8, 8, 8,

  4, 8, 8, 4, 8, 8, 4, 8,
  8, 4, 8, 4, 8, 8, 4, 8,

  8, 8, 8, 4, 8, 8, 8, 8,
  4, 8, 8, 8, 4, 8, 8, 8,

  4, 8, 8, 4, 8, 8, 4, 8,
  8, 4, 8, 4, 8, 8, 4, 8,

  8, 8, 8, 4, 8, 8, 8, 8,
  4, 8, 8, 8, 4, 8, 8, 8,

  8, 8, 8, 8, 8, 8, 8, 8,
  8, 8, 8, 8, 8, 8, 8, 8,

  8, 8, 8, 8, 8, 8, 8, 8,
  4, 8, 4, 4, 4, 8, 8, 8,

  8, 8, 8, 8, 8, 8, 8, 8,
  8, 8, 8, 8, 8, 8, 8, 8,

  8, 4, 8, 8, 4, 8, 8, 4,
  4, 8, 8, 8, 4, 8, 8, 8
};

const int numNotes = sizeof(melody) / sizeof(melody[0]);
int currentNote = 0;

unsigned long lastPrintTime = 0;
const unsigned long printInterval = 500;

void setup() {
  Serial.begin(9600);
  pinMode(LED, OUTPUT);
  analogWrite(LED, 0);
  pinMode(BUTTON, INPUT);
  pinMode(BUZZER, OUTPUT);
  noTone(BUZZER);
  pinMode(potentiometer, INPUT);
}

void loop() {
  button_state = digitalRead(BUTTON);

  // Toggle LED and song playback when button is pressed
  if (button_state == HIGH && last_button_state == LOW) {
    led_on = !led_on;
    song_playing = led_on;

    if (led_on) {
      currentNote = 0;
      Serial.println("LED ON - Song started");
    } else {
      analogWrite(LED, 0);
      noTone(BUZZER);
      Serial.println("LED OFF - Song stopped");
    }

    delay(50); // simple debounce delay
  }
  last_button_state = button_state;

  // Read potentiometer (0-1023 -> 0-100)
  int sensor_value = analogRead(potentiometer);
  int value = map(sensor_value, 0, 1023, 0, 100);

  // Update LED brightness when on
  if (led_on) {
    int brightness = map(value, 0, 100, 0, 255);
    analogWrite(LED, brightness);
  }

  // Print pot value every 500 ms
  unsigned long currentMillis = millis();
  if (currentMillis - lastPrintTime >= printInterval) {
    lastPrintTime = currentMillis;
    Serial.print("Potentiometer value: ");
    Serial.println(value);
  }

  // Play melody step-by-step while active; pot (0-100) adjusts tempo (60 to 240 BPM)
  if (song_playing) {
    int bpm = map(value, 0, 100, 60, 240);
    unsigned long wholeNoteMs = (60000UL * 4UL) / bpm;
    unsigned long noteDuration = wholeNoteMs / noteDurations[currentNote];

    if (melody[currentNote] > 0) {
      tone(BUZZER, melody[currentNote], noteDuration * 0.9);
    } else {
      noTone(BUZZER);
    }

    delay(noteDuration);
    noTone(BUZZER);

    currentNote++;
    if (currentNote >= numNotes) {
      currentNote = 0; // loop the full sequence while active
    }
  }
}