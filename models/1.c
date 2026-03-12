#include <stdio.h>
#include <stdlib.h>
#include <ctype.h> // to lower
#include <string.h>

int main()
{

    char palindromo[50] = "yo hago yoga hey";

    scanf("%s", palindromo);

    int longitud = strlen(palindromo);

    // printf("\n %d ", longitud%7);
    printf("\n %s ", palindromo);

    for (int i = 0; i < longitud; i++)
    {
        if (isupper(palindromo[i]))
        {                                           // Verifica si el carácter es una letra mayúscula
            palindromo[i] = tolower(palindromo[i]); // Convierte el carácter a minúscula
        }
    }

    // printf("\n %c ", palindromo[15]);

    /// if(0)

    //    if(longitud%2 == 0){
    //        printf("verdadero");
    //    }else {
    //        printf("falso");
    //    }

    int x = longitud - 1;
    int i = 0;
    int flag = 0;

    //    if(longitud%2 == 0){
    //        longitud = longitud / 2;
    //    }else {
    //        longitud = (longitud - 1) / 2;
    //    }
    printf("\n %d ", x);

    while (i < longitud && flag == 0)
    {

        if (palindromo[i] == ' ')
        {
            i++;
            continue;
        }
        if (palindromo[x] == ' ')
        {
            x--;
            continue;
        }

        if (palindromo[i] == palindromo[x])
        {
            flag = 0;
        }
        else
        {
            flag = 1;
        }

        printf("\n %c - %c", palindromo[i], palindromo[x]);
        i++;
        x--;
    }

    if (flag == 0)
    {
        printf("\n\nEl texto es un palindromo");
    }
    else
    {
        printf("\n\nEl texto no es un palindromo");
    }
}