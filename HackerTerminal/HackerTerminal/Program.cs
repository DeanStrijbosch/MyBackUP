using System;
using System.Collections.Generic;
using System.Linq;
using System.Text;
using System.Threading.Tasks;

namespace HackerTerminal
{
    class Program
    {
        static void Main(string[] args)
        {
            string userName = "DEAN";
            string status = "ONLINE";
            string accessLevel = "STUDENT";
            string favouriteGame = "RDR2";
            int age = 20;

            Console.WriteLine("========================");
            Console.WriteLine("HACKER TERMINAL");
            Console.WriteLine("========================");
            Console.WriteLine();
            Console.WriteLine("User:");
            Console.WriteLine(userName);
            Console.WriteLine();
            Console.WriteLine("Status:");
            Console.WriteLine(status);
            Console.WriteLine();
            Console.WriteLine("Bronze: Access Level");
            Console.WriteLine(accessLevel);
            Console.WriteLine();
            Console.WriteLine("Silver: Favourite Game");
            Console.WriteLine(favouriteGame);
            Console.WriteLine();
            Console.WriteLine("Gold: Age");
            Console.WriteLine(age);

            Console.ReadKey();
            Console.Clear();
            Console.WriteLine("SYSTEM CHECK COMPLETE");

        }
    }
}
