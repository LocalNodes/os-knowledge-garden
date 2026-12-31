# The website, built from the repository's root:
#   docker build -f frontend/web/Dockerfile .
FROM node:22-slim AS build
ENV NEXT_TELEMETRY_DISABLED=1
WORKDIR /repo/frontend/web
COPY frontend/web/package.json frontend/web/package-lock.json ./
RUN npm ci
COPY frontend/web/ ./
COPY frontend/shared/src/ ../shared/src/
COPY html/modules/custom/localnodes_platform/css/ln-tokens.css /repo/html/modules/custom/localnodes_platform/css/
RUN npm run build && npm prune --omit=dev && rm -rf .next/cache

FROM node:22-slim
ENV NODE_ENV=production NEXT_TELEMETRY_DISABLED=1
WORKDIR /repo/frontend/web
COPY --from=build --chown=node:node /repo/frontend/web/package.json /repo/frontend/web/next.config.ts ./
COPY --from=build --chown=node:node /repo/frontend/web/node_modules ./node_modules
COPY --from=build --chown=node:node /repo/frontend/web/.next ./.next
USER node
EXPOSE 3000
# SITE_URL and SITE_NAME are read when it runs, so one image serves any site.
CMD ["node_modules/.bin/next", "start", "-p", "3000"]
