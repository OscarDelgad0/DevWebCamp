#include <stdio.h>
#include <stdlib.h>

int suma(int a, int b)
{
    return a + b;
}

int resta(int a, int b)
{
    return a - b;
}

int multiplicacion(int a, int b)
{
    return a * b;
}

float division(int a, int b)
{
    float fa = (float)a;
    float fb = (float)b;
    return fa / fb;
}

int main()
{

    char opc;
    int a, b, res;
    float fres;

    do
    {
        fflush(stdin);
        printf(
            "Programa de operaciones aritmeticas \n");

        printf("\n Elige una opción:");
        printf("\n a.- Suma");
        printf("\n b.- Resta");
        printf("\n c.- Multiplicacion");
        printf("\n d.- Division ");
        printf("\n e.- Salir ");

        printf("\n\n Ingresa tu opcion: ");
        scanf("%c", &opc);

        // Ingresar numeros
        printf(" Ingresar el primer numero: ");
        scanf("%d", &a);
        printf(" Ingresar el segundo numero: ");
        scanf("%d", &b);

        if (opc == 'd')
        {
            if (a == 0 || b == 0)
            {
                printf("Para dividir, no puedes ingresar el 0");
                break;
            }
        }

        switch (opc)
        {
        // Suma de los numeros
        case 'a':
            res = suma(a, b);
            printf(" La suma es: %d \n\n ", res);
            break;

        // Resta de los numeros
        case 'b':
            res = resta(a, b);
            printf(" La suma es: %d \n\n ", res);
            break;

        // Multiplicación de los numeros
        case 'c':
            res = multiplicacion(a, b);
            printf(" La suma es: %d \n\n ", res);
            break;

        // División entre numeros
        case 'd':
            fres = division(a, b);
            printf(" La suma es: %.2f \n\n ", fres);
            break;
        }

        system("pause");
        system("cls");

    } while (opc != 'e');

    return 0;
}
