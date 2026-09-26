/*
ATIVIDADE 4:
Crie um programa em C que peça ao usuário para digitar duas notas (valores reais).
O programa deve calcular a média das notas e exibir:
“Reprovado” se a média for menor que 5.
“Em recuperação” se a média for entre 5 (inclusive) e 6.9. 
“Aprovado” se a média for 7 ou mais.
*/

#include <stdio.h>
#include <locale.h>

int main()
{
    setlocale(LC_ALL, "Portuguese");
    
    float nota;
    float soma = 0;
    float media;
    int contador = 1;
    
    printf("===== RESULTADO FINAL =====\n");
    printf("Digite Duas Notas (de 0 a 10), uma de cada vez, para calcular sua Média.\n\n");
    printf("Critérios de Classificação:\n");
    printf("- Média menor que 5,0     → Reprovado\n");
    printf("- Média entre 5,0 e 6,9   → Em recuperação\n");
    printf("- Média 7,0 ou mais       → Aprovado\n\n");

    
    while(contador <= 2) {
        printf("Digite sua %dª Nota: ", contador);
        
        if (scanf("%f", &nota) != 1) {
            printf("Entrada inválida! Digite apenas números.\n");
            while (getchar() != '\n');
            continue;
        }
        
        if (nota < 0 || nota > 10) {
            printf("Nota inválida! Digite um valor entre 0 e 10.\n");
            continue;
        }
        
        soma = soma + nota;
        contador++;
    }
    
    media = soma / 2;
    
    printf("\nSua média é: '%.2f' ", media);

    if (media < 5) {
        printf("Você está Reprovado.\n");
        
    } else if (media < 7) {
        printf("Você está em Recuperação.\n");
        
    } else {
        printf("Você está Aprovado.\n");
    }
    
    printf("-- FIM DO PROGRAMA --");
    return 0;
}
