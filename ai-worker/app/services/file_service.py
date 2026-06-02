import os


class FileService:
    def ensure_file_exists(self, path: str) -> None:
        if not os.path.exists(path):
            raise FileNotFoundError(f"Arquivo não encontrado: {path}")

    def ensure_parent_directory(self, path: str) -> None:
        os.makedirs(os.path.dirname(path), exist_ok=True)

    def remove_file_if_exists(self, path: str) -> None:
        if os.path.exists(path):
            os.remove(path)

