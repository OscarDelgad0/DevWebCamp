/// Instrucciones
/// 1.- Pedir el numero
/// 2.- Identificar si un numero es par
/// 3.- Realizar la suma
int num, aux, sum;
/// 1*
printf("Suma de numeros pares hasta N ");
printf("\nDame el numero; ");
scanf("%d", &num);
aux = num;
/// 2* solución utilizando % o empezar desde 2 y sumar 2 en 2

for (int i = 2; i <= num; i++)
{
    if (i % 2 == 0)
    {
        sum = sum + i;
        printf("%d", i);
    }
}

printf("\nLa suma hasta %d: es %d", aux, sum);

for (int i = 0; i <= num; i += 2)
{
    sum = sum + 1;
}
