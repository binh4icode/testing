import speech_recognition as sr
import pyttsx3
import datetime
import webbrowser

# Voice setup
engine = pyttsx3.init()

def talk(text):
    print("Assistant:", text)
    engine.say(text)
    engine.runAndWait()

def listen():
    recognizer = sr.Recognizer()

    with sr.Microphone() as source:
        print("Listening...")
        recognizer.adjust_for_ambient_noise(source)
        audio = recognizer.listen(source)

    try:
        command = recognizer.recognize_google(audio)
        command = command.lower()
        print("You said:", command)
        return command
    except:
        talk("Sorry, I did not understand.")
        return ""

talk("Hello! I am your Python assistant.")

while True:
    command = listen()

    if "hello" in command:
        talk("Hi there!")

    elif "your name" in command:
        talk("My name is Robo Buddy.")

    elif "time" in command:
        now = datetime.datetime.now().strftime("%I:%M %p")
        talk("The time is " + now)

    elif "joke" in command:
        talk("Why did the computer go to the doctor? Because it had a virus!")

    elif "open youtube" in command:
        talk("Opening YouTube.")
        webbrowser.open("https://youtube.com")

    elif "stop" in command or "bye" in command:
        talk("Goodbye!")
        break

    else:
        talk("I do not know that command yet.")