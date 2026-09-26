/* 
ATIVIDADE 3:
Escreva um programa em C que peça ao usuário para digitar 5 números inteiros, um por vez, e ao final exiba a soma total desses números.
*/

#include <stdio.h>
#include <locale.h>

int main()
{
    setlocale(LC_ALL, "Portuguese");

    int Numero;
    int SomaNumeros = 0;
    int contador = 1;
    
    printf("===== SOMA DOS NÚMEROS =====\n");
    printf("Digite 5 Números, um por vez. Ao final, mostraremos a Soma Total deles.\n\n");

    while (contador <= 5) {
        
        printf("Digite o %dº Número: ", contador);
        
        if (scanf("%d", &Numero) != 1) {
            printf("Entrada inválida! Digite apenas números.\n");
            scanf("%*s");
            continue;
        }
        
        if (Numero <= 0 ) {
            printf("O número deve ser maior que zero.\n");
            continue;
        }
        
        SomaNumeros = SomaNumeros + Numero;
        contador++;
    }

    printf("Soma Total dos Números: %d\n", SomaNumeros);
  
    printf("\n-- FIM DO PROGRAMA --");
    return 0;
}
