const int button = 2;
const int led1 = 3;
const int led2 = 4;
const int led3 = 5;
const int led4 = 6;
const int led5 = 7;

int buttonState = HIGH;
int lastButtonState = HIGH;
int lightMode = 0;

void setup()
{
    // Use internal pull-up resistor to prevent floating noise
    // (Wire your button so it connects Pin 2 to GND when pressed)
    pinMode(button, INPUT);

    pinMode(led1, OUTPUT);
    pinMode(led2, OUTPUT);
    pinMode(led3, OUTPUT);
    pinMode(led4, OUTPUT);
    pinMode(led5, OUTPUT);
    
    Serial.begin(9600);
    Serial.println("hello");
    ledsUit();
}

// Alle LED's aanzetten
void ledsAan()
{
    digitalWrite(led1, HIGH);
    digitalWrite(led2, HIGH);
    digitalWrite(led3, HIGH);
    digitalWrite(led4, HIGH);
    digitalWrite(led5, HIGH);
}

// Alle LED's uitzetten
void ledsUit()
{
    digitalWrite(led1, LOW);
    digitalWrite(led2, LOW);
    digitalWrite(led3, LOW);
    digitalWrite(led4, LOW);
    digitalWrite(led5, LOW);
}

void loop()
{
    int reading = digitalRead(button);

    // Check for button press with debounce
    if (reading != lastButtonState)
    {
        delay(50); // Debounce delay
        reading = digitalRead(button);
        if (reading != lastButtonState)
        {
            lastButtonState = reading;

            // Since we use INPUT_PULLUP, pressed = LOW
            if (lastButtonState == LOW)
            {
                lightMode++;
                if (lightMode > 3)
                {
                    lightMode = 0;
                }

                Serial.print("lightMode = ");
                Serial.println(lightMode);
            }
        }
    }

    // Mode handling
    if (lightMode == 0)
    {
        ledsUit();
    }
    else if (lightMode == 1)
    {
        ledsAan();
    }
    else if (lightMode == 2)
    {
        ledsAan();
        delay(300);
        ledsUit();
        delay(300);
    }
    else if (lightMode == 3)
    {
        digitalWrite(led1, HIGH); delay(200); digitalWrite(led1, LOW);
        digitalWrite(led2, HIGH); delay(200); digitalWrite(led2, LOW);
        digitalWrite(led3, HIGH); delay(200); digitalWrite(led3, LOW);
        digitalWrite(led4, HIGH); delay(200); digitalWrite(led4, LOW);
        digitalWrite(led5, HIGH); delay(200); digitalWrite(led5, LOW);
    }
}
