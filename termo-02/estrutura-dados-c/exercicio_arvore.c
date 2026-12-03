#include <stdio.h>
#include <locale.h>
#include <stdlib.h>

typedef struct no{
    int info;
    struct no *esq;
    struct no *dir;
}no;

no* incializa(){
    return NULL;
}

no* insere(no *raiz, int valor){
    if(raiz == NULL){
        raiz = malloc(sizeof(no));
        raiz->info = valor;
        raiz->esq = NULL;
        raiz->dir = NULL;
        return raiz;

    } else if (valor < raiz->info){
        raiz->esq = insere(raiz->esq, valor);
    } else if(valor > raiz->info){
        raiz->dir = insere(raiz->dir, valor);
    } 

    return raiz;
}

void percorre_pre_ordem(no *raiz){
    if(raiz != NULL){
        printf("%d ", raiz->info);
        percorre_pre_ordem(raiz->esq);
        percorre_pre_ordem(raiz->dir);
    }
}

void percorre_em_ordem(no *raiz){
    if(raiz != NULL){
        percorre_em_ordem(raiz->esq);
        printf("%d ", raiz->info);
        percorre_em_ordem(raiz->dir);
    }
}

void percorre_pos_ordem(no *raiz){
    if(raiz != NULL){
        percorre_pos_ordem(raiz->esq);
        percorre_pos_ordem(raiz->dir);
        printf("%d ", raiz->info);
    }
}

no* buscar_valor(no *raiz, int buscar) {
    if (raiz == NULL) {
        return NULL; 
    }

    if (raiz->info == buscar) {
        return raiz;
    }

    if (buscar < raiz->info) {
        return buscar_valor(raiz->esq, buscar);
    } 
    else {
        return buscar_valor(raiz->dir, buscar);
    }
}

void exibir_arvore_visual(no *raiz, int nivel) {
    if (raiz == NULL) {
        return;
    }

    exibir_arvore_visual(raiz->dir, nivel + 1);

    for (int i = 0; i < nivel * 5; i++) {
        printf(" ");
    }
    
    printf("%d\n", raiz->info);

    exibir_arvore_visual(raiz->esq, nivel + 1);
}

no* encontrar_menor(no *raiz){

    if (raiz == NULL) {
        return NULL; 
    }

    if(raiz->esq != NULL){
        return encontrar_menor(raiz->esq);
    }

    return raiz;
}

no* encontrar_maior(no *raiz){
    if (raiz == NULL) {
        return NULL; 
    }

    if(raiz->dir != NULL){
        return encontrar_maior(raiz->dir);
    }
    
    return raiz;
}

no* remover(no *raiz, int valor) {
    if (raiz == NULL) {
        return NULL; 
    }

    if (valor < raiz->info) {
        raiz->esq = remover(raiz->esq, valor);
    } 
    else if (valor > raiz->info) {
        raiz->dir = remover(raiz->dir, valor);
    } 
    else {
        if (raiz->esq == NULL && raiz->dir == NULL) {
            free(raiz);
            return NULL; 
        }
        
        else if (raiz->esq == NULL) {
            no *temp = raiz->dir; 
            free(raiz);
            return temp;
        }
        else if (raiz->dir == NULL) {
            no *temp = raiz->esq; 
            free(raiz);
            return temp;
        }

        else {
            no* substituto = encontrar_menor(raiz->dir);
            
            raiz->info = substituto->info;
            
            raiz->dir = remover(raiz->dir, substituto->info);
        }
    }
    return raiz;
}

no* limpa_memoria(no *raiz){
    if(raiz != NULL){
        limpa_memoria(raiz->esq);
        limpa_memoria(raiz->dir);
        free(raiz);
    }
    return NULL;
}



int main() {
    setlocale(LC_ALL, "Portuguese");
    
    no *raiz = incializa();
    no *resultado;
    int opcao, valor;

    do {
        printf("1. Inserir nó\n");
        printf("2. Percorrer a árvore em pré-ordem\n");
        printf("3. Percorrer a árvore em ordem\n");
        printf("4. Percorrer a árvore em pós-ordem\n");
        printf("5. Buscar um valor na árvore\n");
        printf("6. Exibir a árvore (visualmente)\n");
        printf("7. Encontrar o maior valor\n");
        printf("8. Encontrar o menor valor\n");
        printf("9. Remover um nó\n");
        printf("10. Liberar a memória utilizada\n");
        printf("0. Sair\n");
        printf("Escolha uma opção: ");
        scanf("%d", &opcao);

        switch(opcao) {
            case 1:
                printf("Digite o valor para inserir: ");
                scanf("%d", &valor);
                raiz = insere(raiz, valor);
                printf("Valor inserido com sucesso!\n");
                break;
                
            case 2:
                printf("Pré-ordem: ");
                percorre_pre_ordem(raiz);
                printf("\n");
                break;
                
            case 3:
                printf("Em ordem: ");
                percorre_em_ordem(raiz);
                printf("\n");
                break;
                
            case 4:
                printf("Pós-ordem: ");
                percorre_pos_ordem(raiz);
                printf("\n");
                break;
                
            case 5:
                printf("Digite o valor que deseja buscar: ");
                scanf("%d", &valor);
                resultado = buscar_valor(raiz, valor);
                if (resultado != NULL) {
                    printf("O valor %d foi ENCONTRADO na árvore!\n", resultado->info);
                } else {
                    printf("Valor NAO ENCONTRADO.\n");
                }
                break;
                
            case 6:
                printf("\nÁrvore Visual:\n");
                exibir_arvore_visual(raiz, 0);
                printf("\n");
                break;
                
            case 7:
                resultado = encontrar_maior(raiz);
                if (resultado != NULL) {
                    printf("O MAIOR valor da árvore é: %d\n", resultado->info);
                } else {
                    printf("A árvore está vazia.\n");
                }
                break;
                
            case 8:
                resultado = encontrar_menor(raiz);
                if (resultado != NULL) {
                    printf("O MENOR valor da árvore é: %d\n", resultado->info);
                } else {
                    printf("A árvore está vazia.\n");
                }
                break;
                
            case 9:
                printf("Digite o valor que deseja remover: ");
                scanf("%d", &valor);
                raiz = remover(raiz, valor);
                printf("Se o valor existia, ele foi removido.\n");
                break;
                
            case 10:
                raiz = limpa_memoria(raiz);
                printf("Memória liberada! A árvore agora está vazia.\n");
                break;
                
            case 0:
                raiz = limpa_memoria(raiz);
                printf("Encerrando o programa...\n");
                break;
                
            default:
                printf("Opção inválida! Tente novamente.\n");
        }
        
    } while(opcao != 0);

    return 0;
}