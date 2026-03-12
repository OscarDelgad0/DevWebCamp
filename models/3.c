#include <stdio.h>
#include <stdlib.h>
#include <string.h>

/// Distancia de Hamming

struct Cadenas
{
    char cadena[17];
    char cadenaR[17];
    int dif;
    int id;
};

int main()
{

    /// PASO 1 COLOCAR AMBAS CADENAS
    char A[] = "GAGCCTACTAACGGGAT";
    char B[] = "TTGCAGAGAGAAGGAAT";
    int dif;

    /// Paso 2 mostrar ambas cadenas
    printf("\nCadena original: %s", A);
    printf("\nCadena a evaluar: %s", B);
    printf("\n");
    /// Paso 3 Calcular la distancia de Hamming
    for (int i = 0; A[i] != '\0'; i++)
    {
        if (A[i] != B[i])
        {
            dif++;
        }
    }

    /// Paso 4 Mostrar la distancia de Hamming
    printf("\nDiferencias: %d", dif);
    printf("\n\n");

    /// Paso 5 Mostrar las cadenas, pero unicamente con sus diferencias

    /// Paso 5.1 Mostramos la cadena original
    //    for(int i = 0; A[i] != '\0' ; i++){
    //        printf("%c", A[i]);
    //    }
    printf("%s", A);

    /// Paso 5.2 Imprimimos la cadena pero unicamente con las diferencias
    printf("\n");

    for (int i = 0; A[i] != '\0'; i++)
    {
        if (A[i] != B[i])
        {
            // printf("-");
            printf("%c", B[i]);
        }
        else
        {
            printf("-");
            //            printf("%c", B[i]);
        }
    }

    return 0;
}
