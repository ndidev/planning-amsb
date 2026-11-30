<!--
  @component
    
  Première connexion (initialisation mot de passe).

  Usage :
  ```tsx
  <FirstLogin />
  ```
 -->
<script lang="ts">
  import Notiflix from "notiflix";

  import { appURLs } from "@app/utils";
  import { params } from "@roxi/routify";

  import Chargement from "./components/Chargement.svelte";
  import PasswordForm from "./components/PasswordForm.svelte";
  import InvalidToken from "./components/InvalidToken.svelte";

  const token: string = $params.token;

  let tokenIsValid: null | boolean = null;
  let login: string;

  type TokenInfo = {
    login: string;
  };

  (async () => {
    try {
      await getPasswordInitializationTokenInfo(token);
    } catch (error) {
      Notiflix.Notify.failure(error.message);
    }
  })();

  async function getPasswordInitializationTokenInfo(urlToken: string) {
    const url = new URL(appURLs.auth);
    url.pathname += "get-password-initialization-token-info";

    url.searchParams.append("token", urlToken);

    try {
      const response = await fetch(url);
      if (!response.ok) {
        tokenIsValid = false;
        return;
      }

      const info: TokenInfo = await response.json();

      if (!info.login) {
        throw new Error("Login manquant");
      }

      login = info.login;
      tokenIsValid = true;
    } catch (error) {
      tokenIsValid = false;
    }
  }
</script>

{#if tokenIsValid === null}
  <Chargement />
{:else if tokenIsValid === false}
  <InvalidToken />
{:else}
  <PasswordForm {login} {token} />
{/if}
