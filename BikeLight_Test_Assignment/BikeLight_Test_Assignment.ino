// --- PIN DEFINITIONS ---
const int button = 2;       // Button pin
const int led1 = 3;         // LED 1
const int led2 = 4;         // LED 2
const int led3 = 5;         // LED 3
const int led4 = 6;         // LED 4
const int led5 = 7;         // LED 5

// RGB LED pins
const int rgbRed = 11;
const int rgbGreen = 9;
const int rgbBlue = 10;

// LDR sensor pin
const int ldrPin = A0;      // Analog pin for the photoresistor

// --- VARIABLES ---
int lastButtonState = HIGH;
int lightMode = 0;          // Tracks the current light mode (0 to 4)

// Variables for millis() timing (non-blocking)
unsigned long previousBlinkMillis = 0;
unsigned long previousChaserMillis = 0;
int chaserStep = 1;

void setup()
{
    pinMode(button, INPUT); 
    
    pinMode(led1, OUTPUT);
    pinMode(led2, OUTPUT);
    pinMode(led3, OUTPUT);
    pinMode(led4, OUTPUT);
    pinMode(led5, OUTPUT);
    
    pinMode(rgbRed, OUTPUT);
    pinMode(rgbGreen, OUTPUT);
    pinMode(rgbBlue, OUTPUT);
    
    Serial.begin(9600);
    Serial.println("BikeLightExtended with millis() started!");
    ledsOff();
}

// Helper function: All regular LEDs ON
void ledsOn()
{
    digitalWrite(led1, HIGH);
    digitalWrite(led2, HIGH);
    digitalWrite(led3, HIGH);
    digitalWrite(led4, HIGH);
    digitalWrite(led5, HIGH);
}

// Helper function: All regular LEDs OFF
void ledsOff()
{
    digitalWrite(led1, LOW);
    digitalWrite(led2, LOW);
    digitalWrite(led3, LOW);
    digitalWrite(led4, LOW);
    digitalWrite(led5, LOW);
    
    analogWrite(rgbRed, 0);
    analogWrite(rgbGreen, 0);
    analogWrite(rgbBlue, 0);
}

void loop()
{
    // 1. Read the LDR value (0 to 1023)
    int ldrValue = analogRead(ldrPin);

    // 2. Check if it is dark enough (LDR < 800)
    if (ldrValue < 800)
    {
        int reading = digitalRead(button);

        // Button debounce logic
        if (reading != lastButtonState)
        {
            delay(50); // Short debounce delay
            reading = digitalRead(button);
            if (reading != lastButtonState)
            {
                lastButtonState = reading;

                if (lastButtonState == HIGH)
                {
                    lightMode++;
                    if (lightMode > 4) // 5 modes total: 0, 1, 2, 3, and 4
                    {
                        lightMode = 0;
                    }

                    Serial.print("lightMode = ");
                    Serial.println(lightMode);
                }
            }
        }

        // Get current uptime in milliseconds
        unsigned long currentMillis = millis();

        // --- LIGHT MODES (0 to 4) ---
        if (lightMode == 0)
        {
            ledsOff();
        }
        else if (lightMode == 1)
        {
            ledsOn();
        }
        else if (lightMode == 2)
        {
            // Blinking mode using millis() instead of delay()
            if (currentMillis - previousBlinkMillis >= 300)
            {
                previousBlinkMillis = currentMillis;
                
                // Toggle LEDs state
                static bool blinkState = false;
                blinkState = !blinkState;
                if (blinkState) {
                    ledsOn();
                } else {
                    ledsOff();
                }
            }
        }
        else if (lightMode == 3)
        {
            // Chaser light (Knight Rider effect) using millis()
            if (currentMillis - previousChaserMillis >= 200)
            {
                previousChaserMillis = currentMillis;
                
                ledsOff(); // Turn all off first
                
                if (chaserStep == 1) digitalWrite(led1, HIGH);
                else if (chaserStep == 2) digitalWrite(led2, HIGH);
                else if (chaserStep == 3) digitalWrite(led3, HIGH);
                else if (chaserStep == 4) digitalWrite(led4, HIGH);
                else if (chaserStep == 5) digitalWrite(led5, HIGH);
                
                chaserStep++;
                if (chaserStep > 5) {
                    chaserStep = 1;
                }
            }
        }
        else if (lightMode == 4)
        {
            // 5th Mode: RGB LED based on student number calculation
            int studentNumber = 91987; // <-- Replace with your actual student number!
            int rgbValue = ceil((float)studentNumber / 600.0); 
            if (rgbValue > 255) rgbValue = 255; 

            analogWrite(rgbRed, rgbValue);
            analogWrite(rgbGreen, rgbValue);
            analogWrite(rgbBlue, rgbValue);
            
            ledsOff(); // Keep regular LEDs off
        }
    }
    else
    {
        // Too bright: bike lights stay off automatically
        ledsOff();
    }
}