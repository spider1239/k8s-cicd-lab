# k8s-cicd-lab

練習 CI/CD 的最小專案：GitHub Actions 建 image，推到 GHCR，再部署到本機 Minikube。

```
git push main
   │
   ▼
[CI] GitHub 雲端 runner：PHP lint → buildx 建 amd64+arm64 image → 推到 ghcr.io（tag = commit sha）
   │
   ▼
[CD] 你 Mac 上的 self-hosted runner：kubectl apply → rolling update → rollout status
   │
   ▼
Minikube：2 個 Pod，readinessProbe 通過才接流量
```

## 0. 安裝工具（Apple Silicon）

```bash
brew install --cask docker   # 或 colima + docker CLI
brew install minikube kubectl gh
minikube start
```

## 1. 先在本機手動跑一次（不經過 CI）

```bash
eval $(minikube docker-env)                  # 讓 docker build 直接建進 Minikube
docker build -t k8s-cicd-lab:local .
kubectl apply -f k8s/service.yaml
sed "s|IMAGE_PLACEHOLDER|k8s-cicd-lab:local|" k8s/deployment.yaml | kubectl apply -f -
kubectl rollout status deployment/demo
minikube service demo --url                  # 打開網址，重新整理會看到不同 pod 名稱
```

## 2. 接上 GitHub（CI）

1. `gh auth login`，再 `gh repo create k8s-cicd-lab --public --source=. --push`
2. 第一次 push 後到 GitHub 的 Packages 把 `k8s-cicd-lab` 設成 Public（不然 Minikube 拉不到，要另外設 imagePullSecret）。
3. 開一個 PR，觀察只跑 build、不推 image、不部署。

## 3. 接上 Minikube（CD）

1. repo 的 Settings → Actions → Runners → New self-hosted runner，照指示在 Mac 安裝並啟動 `./run.sh`。
2. 改 `index.php` 的 message，push 到 main，看 deploy job 在你的 Mac 上跑完。
3. `kubectl get pods -w` 看舊 Pod 被新 Pod 逐一替換。

## 練習題

- 故意把 `/healthz` 改成回 500：rollout 會卡住，舊 Pod 繼續服務。用 `kubectl rollout undo deployment/demo` 回滾。
- 故意讓 `php -l` 失敗：CI 紅燈，CD 根本不會跑。
- `kubectl rollout history deployment/demo`：每一版都對得回一個 commit sha。
