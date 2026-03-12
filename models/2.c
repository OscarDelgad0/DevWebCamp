#include <stdio.h>
#include <stdlib.h>

/// Programa para mostrar mensajes dependiendo de la temperatura leida

int main()
{

    int factorial, res = 1;

    printf("\n Ingresa el numero factorial: ");
    scanf("%d", &factorial);

    for (int i = 1; i <= factorial; i++)
    {
        printf(" %d ", i);
        if (i != factorial)
        {
            printf("x");
        }
    }

    printf("\n");

    for (int i = 2; i <= factorial; i++)
    {

        /// 1 * 2, res(2) * 3, res(6) * 4
        printf("\n Resultado de la operacion: %d ", res);
        printf("\n Secuencia de numeros (1 - %d): %d ", factorial, i);

        printf("\n operacion actual: %d x %d", res, i);

        res = res * i;

        printf("\n operacion resultado: %d \n", res);
    }

    printf("\n El resultado del factorial de %d es: %d", factorial, res);
}