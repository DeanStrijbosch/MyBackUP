#include <iostream>
#include <vector>
#include <string>
#include <limits>
#include <iomanip>

using namespace std;

struct Book {
    string title;
    string author;
    int totalPages;
    int pagesRead;
};

vector<Book> library = {
    {"Adrenalina: My Untold Stories", "Zlatan Ibrahimovic", 320, 0}
};

void addBook() {
    Book book;

    cin.ignore(numeric_limits<streamsize>::max(), '\n');

    cout << "\nEnter book title: ";
    if (!getline(cin, book.title)) {
        return;
    }
    if (book.title.empty()) {
        cout << "Book title cannot be empty.\n";
        return;
    }

    cout << "Enter author: ";
    if (!getline(cin, book.author)) {
        return;
    }
    if (book.author.empty()) {
        cout << "Author cannot be empty.\n";
        return;
    }

    cout << "Enter total pages: ";
    cin >> book.totalPages;

    if (cin.fail() || book.totalPages <= 0) {
        if (cin.eof()) {
            return;
        }
        cout << "Please enter a valid number of pages.\n";
        cin.clear();
        cin.ignore(numeric_limits<streamsize>::max(), '\n');
        return;
    }

    book.pagesRead = 0;
    library.push_back(book);

    cout << "Book added successfully!\n";
}

void viewBooks() {
    if (library.empty()) {
        cout << "\nYour reading list is empty.\n";
        return;
    }

    cout << "\n===== MY READING LIST =====\n";

    for (size_t i = 0; i < library.size(); i++) {
        const Book& book = library[i];

        double progress = 0.0;
        if (book.totalPages > 0) {
            progress = 100.0 * book.pagesRead / book.totalPages;
        }

        string status = "Not Started";

        if (book.pagesRead == book.totalPages && book.totalPages > 0) {
            status = "Completed";
        } else if (book.pagesRead > 0) {
            status = "In Progress";
        }

        cout << "\nBook #" << i + 1 << '\n';
        cout << "Title: " << book.title << '\n';
        cout << "Author: " << book.author << '\n';
        cout << "Pages: " << book.pagesRead << "/" << book.totalPages << '\n';

        cout << fixed << setprecision(1);
        cout << "Progress: " << progress << "%\n";
        cout << "Status: " << status << '\n';
    }
}

void updateProgress() {
    if (library.empty()) {
        cout << "\nAdd a book first.\n";
        return;
    }

    viewBooks();

    int choice;
    cout << "\nEnter book number to update: ";
    cin >> choice;

    if (cin.fail()) {
        if (cin.eof()) {
            return;
        }
        cout << "Invalid book number.\n";
        cin.clear();
        cin.ignore(numeric_limits<streamsize>::max(), '\n');
        return;
    }

    if (choice < 1 || choice > static_cast<int>(library.size())) {
        cout << "Invalid book number.\n";
        cin.ignore(numeric_limits<streamsize>::max(), '\n');
        return;
    }

    Book& book = library[choice - 1];

    int pages;
    cout << "Enter total pages read so far: ";
    cin >> pages;

    if (cin.fail()) {
        if (cin.eof()) {
            return;
        }
        cout << "Invalid page count.\n";
        cin.clear();
        cin.ignore(numeric_limits<streamsize>::max(), '\n');
        return;
    }

    if (pages < 0 || pages > book.totalPages) {
        cout << "Invalid page count.\n";
        cin.ignore(numeric_limits<streamsize>::max(), '\n');
        return;
    }

    book.pagesRead = pages;
    cout << "Reading progress updated!\n";
}

int main() {
    int choice;

    while (true) {
        cout << "\n===== C++ READING TRACKER =====\n";
        cout << "1. Add a book\n";
        cout << "2. View my books\n";
        cout << "3. Update reading progress\n";
        cout << "4. Exit\n";
        cout << "Choose an option: ";

        cin >> choice;

        if (cin.fail()) {
            if (cin.eof()) {
                break;
            }
            cout << "Please enter a number from 1 to 4.\n";
            cin.clear();
            cin.ignore(numeric_limits<streamsize>::max(), '\n');
            continue;
        }

        switch (choice) {
            case 1:
                addBook();
                break;
            case 2:
                viewBooks();
                break;
            case 3:
                updateProgress();
                break;
            case 4:
                cout << "Happy reading! Goodbye.\n";
                return 0;
            default:
                cout << "Invalid option. Try again.\n";
        }
    }

    return 0;
}