<?php
// Arquivo: app/Models/CupomModel.php

require_once BASE_PATH . '/app/Core/Model.php';

class CupomModel extends Model {

    /**
     * Busca um cupom pelo seu código.
     *
     * @param string $codigo O código do cupom a ser procurado.
     * @return array|false Retorna os dados do cupom se encontrado e válido, caso contrário, retorna false.
     */
    public function findByCodigo(string $codigo) {
        try {
            // Procura por um cupom que tenha o código correspondente e que esteja ativo
            $stmt = $this->db->prepare("SELECT * FROM cupons WHERE codigo = :codigo AND ativo = 1");
            $stmt->bindParam(':codigo', $codigo);
            $stmt->execute();
            $cupom = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$cupom) {
                return false; // Cupom não existe ou não está ativo
            }
            
            // Valida a data de validade do cupom
            $dataValidade = new DateTime($cupom['data_validade']);
            $hoje = new DateTime(); // Pega a data e hora atuais

            // Compara se a data de hoje já ultrapassou a data de validade
            if ($hoje->format('Y-m-d') > $dataValidade->format('Y-m-d')) {
                return false; // Cupom expirado
            }

            // Se todas as validações passaram, retorna os dados do cupom
            return $cupom;

        } catch (PDOException $e) {
            error_log("Erro ao buscar cupom por código ({$codigo}): " . $e->getMessage());
            return false;
        }
    }
}
                    cepInput.value = ''; // Limpa o campo de CEP após a busca
                })
                .catch(error => {
                    cepLoading.classList.add('d-none');
                    cepError.textContent = error.message || 'Erro ao buscar CEP.';
                    cepError.classList.remove('d-none');
                });
        });
    });
    </script>